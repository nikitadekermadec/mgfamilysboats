<?php

declare(strict_types=1);

namespace App\Repositories;

class EmailLogRepository extends BaseRepository
{
    protected string $table = 'email_logs';

    public function findWithFilters(array $filters = []): array
    {
        $sql = <<<SQL
SELECT
    el.*,
    r.reference AS reservation_reference,
    r.status AS reservation_status,
    r.slot_date AS reservation_slot_date,
    b.name AS boat_name,
    c.first_name AS client_first_name,
    c.last_name AS client_last_name,
    c.email AS client_email
FROM email_logs el
LEFT JOIN reservations r ON r.id = el.related_reservation_id
LEFT JOIN boats b ON b.id = r.boat_id
LEFT JOIN clients c ON c.id = r.client_id
WHERE 1 = 1
SQL;

        $params = [];

        if (!empty($filters['status'])) {
            $sql .= ' AND el.status = :status';
            $params['status'] = (string) $filters['status'];
        }

        if (!empty($filters['event_type'])) {
            $sql .= ' AND el.event_type = :event_type';
            $params['event_type'] = (string) $filters['event_type'];
        }

        if (!empty($filters['recipient'])) {
            $sql .= ' AND el.recipient_email LIKE :recipient';
            $params['recipient'] = '%' . (string) $filters['recipient'] . '%';
        }

        $sql .= ' ORDER BY el.created_at DESC, el.id DESC LIMIT 200';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findByIdWithReservation(int $id): ?array
    {
        $paymentMethodSelect = $this->hasColumn('requested_payment_method', 'reservations')
            ? 'r.requested_payment_method,'
            : 'NULL AS requested_payment_method,';
        $paymentStatusSelect = $this->hasColumn('payment_status', 'reservations')
            ? 'r.payment_status,'
            : 'NULL AS payment_status,';

        $sql = <<<SQL
SELECT
    el.*,
    r.reference,
    r.boat_id,
    r.slot_date,
    r.start_time,
    r.end_time,
    r.participants_count,
    {$paymentMethodSelect}
    {$paymentStatusSelect}
    r.total_amount,
    r.currency,
    r.status AS reservation_status,
    r.special_requests,
    r.requested_at,
    b.name AS boat_name,
    c.first_name,
    c.last_name,
    c.email,
    c.phone,
    c.country,
    cm.full_name AS contact_full_name,
    cm.email AS contact_email,
    cm.phone AS contact_phone,
    cm.subject AS contact_subject,
    cm.message AS contact_message
FROM email_logs el
LEFT JOIN reservations r ON r.id = el.related_reservation_id
LEFT JOIN boats b ON b.id = r.boat_id
LEFT JOIN clients c ON c.id = r.client_id
LEFT JOIN contact_messages cm ON cm.id = el.related_contact_id
WHERE el.id = :id
LIMIT 1
SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function markSent(int $id, ?string $providerMessageId = null): bool
    {
        return $this->updateById($id, [
            'status' => 'sent',
            'provider_message_id' => $providerMessageId,
            'sent_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function markFailed(int $id, string $error): bool
    {
        return $this->updateById($id, [
            'status' => 'failed',
            'error_message' => mb_substr($error, 0, 2000),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
