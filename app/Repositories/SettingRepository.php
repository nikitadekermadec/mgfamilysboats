<?php

declare(strict_types=1);

namespace App\Repositories;

class SettingRepository extends BaseRepository
{
    protected string $table = 'settings';
    protected string $primaryKey = 'setting_key';

    public function getAllAsKeyValue(): array
    {
        $rows = $this->findAll('group_name ASC, setting_key ASC');
        $data = [];

        foreach ($rows as $row) {
            $data[$row['setting_key']] = $row['setting_value'];
        }

        return $data;
    }

    public function upsert(string $key, string $value, string $type = 'string', string $group = 'general', ?int $adminId = null): bool
    {
        $sql = <<<SQL
INSERT INTO settings (setting_key, setting_value, type, group_name, updated_by_admin_id)
VALUES (:setting_key, :setting_value, :type, :group_name, :updated_by_admin_id)
ON DUPLICATE KEY UPDATE
setting_value = VALUES(setting_value),
type = VALUES(type),
group_name = VALUES(group_name),
updated_by_admin_id = VALUES(updated_by_admin_id),
updated_at = CURRENT_TIMESTAMP
SQL;

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'setting_key' => $key,
            'setting_value' => $value,
            'type' => $type,
            'group_name' => $group,
            'updated_by_admin_id' => $adminId,
        ]);
    }
}
