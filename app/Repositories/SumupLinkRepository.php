<?php

declare(strict_types=1);

namespace App\Repositories;

class SumupLinkRepository extends BaseRepository
{
    protected string $table = 'sumup_links';

    public function all(): array
    {
        return $this->findAll('is_active DESC, amount ASC, id DESC');
    }

    public function find(int $id): ?array
    {
        return $this->findById($id);
    }

    public function create(array $data): int
    {
        return $this->insert($this->payload($data, true));
    }

    public function update(int $id, array $data): bool
    {
        return $this->updateById($id, $this->payload($data, false));
    }

    public function deactivate(int $id): bool
    {
        return $this->updateById($id, [
            'is_active' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function delete(int $id): bool
    {
        return $this->deactivate($id);
    }

    public function findActiveByAmount(float $amount): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT *
            FROM sumup_links
            WHERE is_active = 1
              AND amount = :amount
            ORDER BY COALESCE(updated_at, created_at) DESC, id DESC
            LIMIT 1'
        );
        $stmt->execute([
            'amount' => number_format($amount, 2, '.', ''),
        ]);

        $row = $stmt->fetch();

        return $row ?: null;
    }

    private function payload(array $data, bool $isCreate): array
    {
        $payload = [
            'label' => trim((string) ($data['label'] ?? '')),
            'amount' => number_format((float) ($data['amount'] ?? 0), 2, '.', ''),
            'url' => trim((string) ($data['url'] ?? '')),
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($isCreate) {
            $payload['created_at'] = date('Y-m-d H:i:s');
        }

        return $payload;
    }
}
