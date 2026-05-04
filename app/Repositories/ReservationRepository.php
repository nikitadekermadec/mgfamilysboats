<?php

declare(strict_types=1);

namespace App\Repositories;

class ReservationRepository extends BaseRepository
{
    protected string $table = 'reservations';

    public function findAllWithRelations(): array
    {
        $sql = <<<SQL
SELECT
    r.*,
    b.name AS boat_name,
    c.first_name,
    c.last_name,
    c.email,
    c.phone
FROM reservations r
INNER JOIN boats b ON b.id = r.boat_id
INNER JOIN clients c ON c.id = r.client_id
ORDER BY r.requested_at DESC
SQL;

        return $this->db->query($sql)->fetchAll();
    }

    public function findByIdWithRelations(int $id): ?array
    {
        $sql = <<<SQL
SELECT r.*, b.name AS boat_name, c.first_name, c.last_name, c.email, c.phone, c.country
FROM reservations r
INNER JOIN boats b ON b.id = r.boat_id
INNER JOIN clients c ON c.id = r.client_id
WHERE r.id = :id
LIMIT 1
SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findByIdForUpdate(int $id): ?array
    {
        $sql = 'SELECT * FROM reservations WHERE id = :id LIMIT 1 FOR UPDATE';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findByAvailabilityIdForUpdate(int $availabilityId): array
    {
        $sql = <<<SQL
SELECT
    r.*,
    b.name AS boat_name,
    c.first_name,
    c.last_name,
    c.email,
    c.phone
FROM reservations r
INNER JOIN boats b ON b.id = r.boat_id
INNER JOIN clients c ON c.id = r.client_id
WHERE r.availability_id = :availability_id
ORDER BY r.requested_at ASC, r.id ASC
FOR UPDATE
SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['availability_id' => $availabilityId]);

        return $stmt->fetchAll();
    }

    public function existsActiveByAvailabilityId(int $availabilityId, ?int $excludeReservationId = null): bool
    {
        $sql = <<<SQL
SELECT 1
FROM reservations
WHERE availability_id = :availability_id
  AND status IN ('pending', 'confirmed', 'completed')
SQL;

        $params = [
            'availability_id' => $availabilityId,
        ];

        if ($excludeReservationId !== null) {
            $sql .= ' AND id <> :exclude_reservation_id';
            $params['exclude_reservation_id'] = $excludeReservationId;
        }

        $sql .= ' LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() !== false;
    }

    public function findActiveConflictByBoatAndDate(int $boatId, string $date, int $excludeReservationId): ?array
    {
        $sql = <<<SQL
SELECT r.*, c.first_name, c.last_name
FROM reservations r
INNER JOIN clients c ON c.id = r.client_id
WHERE r.boat_id = :boat_id
  AND r.slot_date = :slot_date
  AND r.status IN ('pending', 'confirmed', 'completed')
  AND r.id <> :exclude_reservation_id
ORDER BY r.requested_at ASC, r.id ASC
LIMIT 1
SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'boat_id' => $boatId,
            'slot_date' => $date,
            'exclude_reservation_id' => $excludeReservationId,
        ]);
        $row = $stmt->fetch();

        return $row ?: null;
    }
}
