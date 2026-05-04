<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

abstract class BaseRepository
{
    protected PDO $db;
    protected string $table;
    protected string $primaryKey = 'id';
    private array $columnExistsCache = [];

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function findById(int|string $id): ?array
    {
        $sql = sprintf('SELECT * FROM %s WHERE %s = :id LIMIT 1', $this->table, $this->primaryKey);
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findAll(string $orderBy = 'id DESC'): array
    {
        $sql = sprintf('SELECT * FROM %s ORDER BY %s', $this->table, $orderBy);
        return $this->db->query($sql)->fetchAll();
    }

    public function insert(array $data): int
    {
        $columns = array_keys($data);
        $placeholders = array_map(static fn (string $column): string => ':' . $column, $columns);

        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $this->table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function updateById(int|string $id, array $data): bool
    {
        $sets = array_map(static fn (string $column): string => sprintf('%s = :%s', $column, $column), array_keys($data));
        $sql = sprintf('UPDATE %s SET %s WHERE %s = :_id', $this->table, implode(', ', $sets), $this->primaryKey);

        $stmt = $this->db->prepare($sql);
        $data['_id'] = $id;

        return $stmt->execute($data);
    }

    public function deleteById(int|string $id): bool
    {
        $sql = sprintf('DELETE FROM %s WHERE %s = :id', $this->table, $this->primaryKey);
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function hasColumn(string $column, ?string $table = null): bool
    {
        $tableName = $table ?? $this->table;

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $tableName) || !preg_match('/^[a-zA-Z0-9_]+$/', $column)) {
            return false;
        }

        $cacheKey = $tableName . '.' . $column;

        if (array_key_exists($cacheKey, $this->columnExistsCache)) {
            return $this->columnExistsCache[$cacheKey];
        }

        try {
            $stmt = $this->db->prepare(
                'SELECT 1
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = :table_name
                  AND COLUMN_NAME = :column_name
                LIMIT 1'
            );
            $stmt->execute([
                'table_name' => $tableName,
                'column_name' => $column,
            ]);

            return $this->columnExistsCache[$cacheKey] = $stmt->fetchColumn() !== false;
        } catch (\Throwable $e) {
            logger('error', 'Database column lookup failed', [
                'table' => $tableName,
                'column' => $column,
                'error' => $e->getMessage(),
            ]);

            return $this->columnExistsCache[$cacheKey] = false;
        }
    }
}
