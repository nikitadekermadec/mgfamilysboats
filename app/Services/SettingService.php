<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Session;
use App\Repositories\SettingRepository;

class SettingService
{
    public function __construct(private readonly SettingRepository $settingRepository = new SettingRepository())
    {
    }

    public function all(): array
    {
        return $this->settingRepository->getAllAsKeyValue();
    }

    public function updateMany(array $settings): void
    {
        $adminId = Session::get('admin.id');

        foreach ($settings as $key => $value) {
            $this->settingRepository->upsert(
                (string) $key,
                is_scalar($value) ? (string) $value : json_encode($value, JSON_UNESCAPED_UNICODE),
                'string',
                'general',
                is_numeric($adminId) ? (int) $adminId : null
            );
        }
    }
}
