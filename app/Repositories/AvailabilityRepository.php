<?php

declare(strict_types=1);

namespace App\Repositories;

class AvailabilityRepository extends BaseRepository
{
    protected string $table = 'availabilities';

    public function findByBoatAndDateRange(int $boatId, string $dateFrom, string $dateTo): array
    {
        $sql = <<<SQL
SELECT id, boat_id, date, start_time, end_time, slot_type, status, block_reason
FROM availabilities
WHERE boat_id = :boat_id
  AND date BETWEEN :date_from AND :date_to
ORDER BY date ASC, start_time ASC
SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'boat_id' => $boatId,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ]);

        return $stmt->fetchAll();
    }

    public function findAvailableByBoatAndDate(int $boatId, string $date): array
    {
        $sql = 'SELECT * FROM availabilities WHERE boat_id = :boat_id AND date = :date AND status = :status ORDER BY start_time ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'boat_id' => $boatId,
            'date' => $date,
            'status' => 'available',
        ]);

        return $stmt->fetchAll();
    }

    public function markStatus(int $id, string $status): bool
    {
        return $this->updateById($id, ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);
    }

    public function findByIdForUpdate(int $id): ?array
    {
        $sql = 'SELECT * FROM availabilities WHERE id = :id LIMIT 1 FOR UPDATE';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findByIdWithBoatForUpdate(int $id): ?array
    {
        $sql = <<<SQL
SELECT a.*, b.name AS boat_name, b.capacity AS boat_capacity, b.status AS boat_status
FROM availabilities a
INNER JOIN boats b ON b.id = a.boat_id
WHERE a.id = :id
LIMIT 1
FOR UPDATE
SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findByBoatAndDateForUpdate(int $boatId, string $date, ?int $excludeId = null): array
    {
        $sql = <<<SQL
SELECT *
FROM availabilities
WHERE boat_id = :boat_id
  AND date = :date
SQL;

        $params = [
            'boat_id' => $boatId,
            'date' => $date,
        ];

        if ($excludeId !== null) {
            $sql .= ' AND id <> :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $sql .= ' ORDER BY id ASC FOR UPDATE';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function reserveIfAvailable(int $id): bool
    {
        $sql = <<<SQL
UPDATE availabilities
SET status = :next_status, updated_at = :updated_at
WHERE id = :id
  AND status = :current_status
SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'current_status' => 'available',
            'next_status' => 'reserved',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $stmt->rowCount() > 0;
    }

    public function releaseIfReserved(int $id): bool
    {
        $sql = <<<SQL
UPDATE availabilities
SET status = :next_status, updated_at = :updated_at
WHERE id = :id
  AND status = :current_status
SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'current_status' => 'reserved',
            'next_status' => 'available',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $stmt->rowCount() > 0;
    }

    public function findOverlappingForUpdate(int $boatId, string $date, string $start, string $end, ?int $excludeId = null): array
    {
        $sql = <<<SQL
SELECT *
FROM availabilities
WHERE boat_id = :boat_id
  AND date = :date
  AND start_time < :end_time
  AND end_time > :start_time
SQL;

        $params = [
            'boat_id' => $boatId,
            'date' => $date,
            'start_time' => $start,
            'end_time' => $end,
        ];

        if ($excludeId !== null) {
            $sql .= ' AND id <> :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $sql .= ' ORDER BY start_time ASC, id ASC FOR UPDATE';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
