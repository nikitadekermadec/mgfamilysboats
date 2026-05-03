<?php

declare(strict_types=1);

namespace App\Repositories;

class BoatRepository extends BaseRepository
{
    protected string $table = 'boats';

    public function findAllForAdmin(): array
    {
        $sql = <<<SQL
SELECT
    b.*,
    COALESCE(a_counts.availabilities_count, 0) AS availabilities_count,
    COALESCE(r_counts.reservations_count, 0) AS reservations_count,
    bi.file_path AS cover_image,
    bi.alt_text AS cover_alt
FROM boats b
LEFT JOIN (
    SELECT boat_id, COUNT(*) AS availabilities_count
    FROM availabilities
    GROUP BY boat_id
) a_counts ON a_counts.boat_id = b.id
LEFT JOIN (
    SELECT boat_id, COUNT(*) AS reservations_count
    FROM reservations
    GROUP BY boat_id
) r_counts ON r_counts.boat_id = b.id
LEFT JOIN boat_images bi ON bi.id = (
    SELECT bi2.id
    FROM boat_images bi2
    WHERE bi2.boat_id = b.id
    ORDER BY bi2.is_cover DESC, bi2.sort_order ASC, bi2.id ASC
    LIMIT 1
)
ORDER BY b.sort_order ASC, b.id DESC
SQL;

        return $this->db->query($sql)->fetchAll();
    }

    public function findActive(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM boats WHERE status = :status ORDER BY is_featured DESC, sort_order ASC, id DESC');
        $stmt->execute(['status' => 'active']);
        return $stmt->fetchAll();
    }

    public function findByIds(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn (int $id): bool => $id > 0)));

        if ($ids === []) {
            return [];
        }

        $placeholders = implode(', ', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("SELECT * FROM boats WHERE id IN ({$placeholders}) ORDER BY name ASC");
        $stmt->execute($ids);

        return $stmt->fetchAll();
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM boats WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = 'SELECT 1 FROM boats WHERE slug = :slug';
        $params = ['slug' => $slug];

        if ($excludeId !== null) {
            $sql .= ' AND id <> :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $sql .= ' LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() !== false;
    }
}
