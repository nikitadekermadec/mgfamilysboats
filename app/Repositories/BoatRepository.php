<?php

declare(strict_types=1);

namespace App\Repositories;

class BoatRepository extends BaseRepository
{
    protected string $table = 'boats';

    public function findActive(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM boats WHERE status = :status ORDER BY is_featured DESC, sort_order ASC, id DESC');
        $stmt->execute(['status' => 'active']);
        return $stmt->fetchAll();
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM boats WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        return $row ?: null;
    }
}
