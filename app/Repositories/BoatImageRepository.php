<?php

declare(strict_types=1);

namespace App\Repositories;

class BoatImageRepository extends BaseRepository
{
    protected string $table = 'boat_images';

    public function findPrimaryByBoatIds(array $boatIds): array
    {
        $boatIds = array_values(array_unique(array_map('intval', $boatIds)));
        if ($boatIds === []) {
            return [];
        }

        $placeholders = implode(', ', array_fill(0, count($boatIds), '?'));
        $stmt = $this->db->prepare(
            "SELECT * FROM boat_images WHERE boat_id IN ($placeholders) ORDER BY boat_id ASC, is_cover DESC, sort_order ASC, id ASC"
        );
        $stmt->execute($boatIds);

        $covers = [];
        foreach ($stmt->fetchAll() as $row) {
            $boatId = (int) $row['boat_id'];
            if (!isset($covers[$boatId])) {
                $covers[$boatId] = $row;
            }
        }

        return $covers;
    }

    public function findByBoatId(int $boatId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM boat_images WHERE boat_id = :boat_id ORDER BY is_cover DESC, sort_order ASC, id ASC');
        $stmt->execute(['boat_id' => $boatId]);
        return $stmt->fetchAll();
    }

    public function findCoverByBoatId(int $boatId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM boat_images WHERE boat_id = :boat_id ORDER BY is_cover DESC, sort_order ASC, id ASC LIMIT 1');
        $stmt->execute(['boat_id' => $boatId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function setCoverImage(int $boatId, string $filePath, ?string $altText = null): int
    {
        $ownsTransaction = !$this->db->inTransaction();

        if ($ownsTransaction) {
            $this->db->beginTransaction();
        }

        try {
            $this->db
                ->prepare('UPDATE boat_images SET is_cover = 0 WHERE boat_id = :boat_id')
                ->execute(['boat_id' => $boatId]);

            $id = $this->insert([
                'boat_id' => $boatId,
                'file_path' => $filePath,
                'alt_text' => $altText,
                'is_cover' => 1,
                'sort_order' => 0,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if ($ownsTransaction) {
                $this->db->commit();
            }

            return $id;
        } catch (\Throwable $e) {
            if ($ownsTransaction && $this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
}
