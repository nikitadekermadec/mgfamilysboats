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

    public function findGlobalDateAvailability(string $dateFrom, string $dateTo): array
    {
        $sql = <<<SQL
SELECT
    a.date,
    COUNT(*) AS total_slots,
    SUM(CASE WHEN a.status = 'available' AND b.status = 'active' AND ar.id IS NULL THEN 1 ELSE 0 END) AS available_count,
    SUM(CASE WHEN a.status = 'reserved' THEN 1 ELSE 0 END) AS reserved_count,
    SUM(CASE WHEN a.status IN ('blocked', 'unavailable') THEN 1 ELSE 0 END) AS blocked_count
FROM availabilities a
INNER JOIN boats b ON b.id = a.boat_id
LEFT JOIN reservations ar ON ar.availability_id = a.id AND ar.status IN ('pending', 'confirmed', 'completed')
WHERE a.date BETWEEN :date_from AND :date_to
GROUP BY a.date
ORDER BY a.date ASC
SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ]);

        return $stmt->fetchAll();
    }

    public function findAdminCalendarRows(string $dateFrom, string $dateTo, ?int $boatId = null): array
    {
        $paymentMethodSelect = $this->hasColumn('requested_payment_method', 'reservations')
            ? 'r.requested_payment_method AS reservation_requested_payment_method,'
            : 'NULL AS reservation_requested_payment_method,';
        $paymentStatusSelect = $this->hasColumn('payment_status', 'reservations')
            ? 'r.payment_status AS reservation_payment_status,'
            : 'NULL AS reservation_payment_status,';

        $sql = <<<SQL
SELECT
    a.*,
    b.name AS boat_name,
    b.status AS boat_status,
    bi.file_path AS cover_image,
    bi.alt_text AS cover_alt,
    r.id AS reservation_id,
    r.reference AS reservation_reference,
    r.status AS reservation_status,
    r.participants_count AS reservation_participants_count,
    {$paymentMethodSelect}
    {$paymentStatusSelect}
    c.first_name AS client_first_name,
    c.last_name AS client_last_name,
    c.email AS client_email,
    c.phone AS client_phone
FROM availabilities a
INNER JOIN boats b ON b.id = a.boat_id
LEFT JOIN boat_images bi ON bi.id = (
    SELECT bi2.id
    FROM boat_images bi2
    WHERE bi2.boat_id = b.id
    ORDER BY bi2.is_cover DESC, bi2.sort_order ASC, bi2.id ASC
    LIMIT 1
)
LEFT JOIN reservations r ON r.availability_id = a.id
    AND r.status IN ('pending', 'confirmed', 'completed')
LEFT JOIN clients c ON c.id = r.client_id
WHERE a.date BETWEEN :date_from AND :date_to
SQL;

        $params = [
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ];

        if ($boatId !== null && $boatId > 0) {
            $sql .= ' AND a.boat_id = :boat_id';
            $params['boat_id'] = $boatId;
        }

        $sql .= ' ORDER BY a.date ASC, b.sort_order ASC, b.name ASC, a.id ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findAvailableBoatsByDate(string $date): array
    {
        $sql = <<<SQL
SELECT
    a.id AS availability_id,
    a.date,
    a.start_time,
    a.end_time,
    b.id AS boat_id,
    b.name,
    b.slug,
    b.capacity,
    b.short_description,
    b.engine_power,
    b.price_full_day,
    bi.file_path AS cover_image,
    bi.alt_text AS cover_alt
FROM availabilities a
INNER JOIN boats b ON b.id = a.boat_id
LEFT JOIN boat_images bi ON bi.id = (
    SELECT bi2.id
    FROM boat_images bi2
    WHERE bi2.boat_id = b.id
    ORDER BY bi2.is_cover DESC, bi2.sort_order ASC, bi2.id ASC
    LIMIT 1
)
WHERE a.date = :date
  AND a.status = 'available'
  AND b.status = 'active'
  AND NOT EXISTS (
      SELECT 1
      FROM reservations r
      WHERE r.availability_id = a.id
        AND r.status IN ('pending', 'confirmed', 'completed')
  )
ORDER BY b.is_featured DESC, b.sort_order ASC, b.id DESC
SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['date' => $date]);

        return $stmt->fetchAll();
    }

    public function findUpcomingPublicAvailabilities(string $dateFrom, int $limit = 6): array
    {
        $limit = max(1, min(24, $limit));

        $sql = <<<SQL
SELECT
    a.id AS availability_id,
    a.date,
    a.start_time,
    a.end_time,
    a.status,
    b.id AS boat_id,
    b.name AS boat_name,
    b.slug AS boat_slug,
    b.capacity AS boat_capacity,
    b.price_full_day AS boat_price_full_day,
    bi.file_path AS cover_image,
    bi.alt_text AS cover_alt
FROM availabilities a
INNER JOIN boats b ON b.id = a.boat_id
LEFT JOIN boat_images bi ON bi.id = (
    SELECT bi2.id
    FROM boat_images bi2
    WHERE bi2.boat_id = b.id
    ORDER BY bi2.is_cover DESC, bi2.sort_order ASC, bi2.id ASC
    LIMIT 1
)
WHERE a.date >= :date_from
  AND a.status = 'available'
  AND b.status = 'active'
  AND NOT EXISTS (
      SELECT 1
      FROM reservations r
      WHERE r.availability_id = a.id
        AND r.status IN ('pending', 'confirmed', 'completed')
  )
ORDER BY a.date ASC, b.is_featured DESC, b.sort_order ASC, b.name ASC
LIMIT {$limit}
SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['date_from' => $dateFrom]);

        return $stmt->fetchAll();
    }

    public function findAvailableByBoatAndDateWithBoat(int $boatId, string $date): ?array
    {
        $sql = <<<SQL
SELECT a.*, b.name AS boat_name, b.capacity AS boat_capacity, b.status AS boat_status
FROM availabilities a
INNER JOIN boats b ON b.id = a.boat_id
WHERE a.boat_id = :boat_id
  AND a.date = :date
  AND a.status = 'available'
  AND b.status = 'active'
  AND NOT EXISTS (
      SELECT 1
      FROM reservations r
      WHERE r.availability_id = a.id
        AND r.status IN ('pending', 'confirmed', 'completed')
  )
ORDER BY a.start_time ASC, a.id ASC
LIMIT 1
SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'boat_id' => $boatId,
            'date' => $date,
        ]);
        $row = $stmt->fetch();

        return $row ?: null;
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
SELECT a.*, b.name AS boat_name, b.capacity AS boat_capacity, b.status AS boat_status, b.price_full_day AS boat_price_full_day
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
