<?php

declare(strict_types=1);

namespace App\Repositories;

class ReservationStatusHistoryRepository extends BaseRepository
{
    protected string $table = 'reservation_status_history';

    public function createEntry(int $reservationId, ?string $oldStatus, string $newStatus, ?int $adminId = null, ?string $note = null): int
    {
        return $this->insert([
            'reservation_id' => $reservationId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by_admin_id' => $adminId,
            'change_note' => $note,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function findByReservationIdWithAdmin(int $reservationId): array
    {
        $sql = <<<SQL
SELECT h.*, a.full_name AS admin_name
FROM reservation_status_history h
LEFT JOIN admins a ON a.id = h.changed_by_admin_id
WHERE h.reservation_id = :reservation_id
ORDER BY h.created_at ASC, h.id ASC
SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['reservation_id' => $reservationId]);

        return $stmt->fetchAll();
    }

    public function findLatestByReservationIdsWithAdmin(array $reservationIds): array
    {
        $reservationIds = array_values(array_unique(array_map('intval', $reservationIds)));
        if ($reservationIds === []) {
            return [];
        }

        $placeholders = [];
        $params = [];

        foreach ($reservationIds as $index => $reservationId) {
            $key = 'reservation_id_' . $index;
            $placeholders[] = ':' . $key;
            $params[$key] = $reservationId;
        }

        $sql = <<<SQL
SELECT h.*, a.full_name AS admin_name
FROM reservation_status_history h
LEFT JOIN admins a ON a.id = h.changed_by_admin_id
WHERE h.reservation_id IN (%s)
ORDER BY h.reservation_id ASC, h.created_at DESC, h.id DESC
SQL;

        $stmt = $this->db->prepare(sprintf($sql, implode(', ', $placeholders)));
        $stmt->execute($params);

        $latestEntries = [];

        foreach ($stmt->fetchAll() as $row) {
            $reservationId = (int) $row['reservation_id'];

            if (!isset($latestEntries[$reservationId])) {
                $latestEntries[$reservationId] = $row;
            }
        }

        return $latestEntries;
    }
}
