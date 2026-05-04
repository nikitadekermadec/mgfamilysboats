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
            $key = (string) $key;
            $this->settingRepository->upsert(
                $key,
                is_scalar($value) ? (string) $value : json_encode($value, JSON_UNESCAPED_UNICODE),
                str_contains($key, 'instructions') || str_contains($key, 'rules') ? 'text' : 'string',
                str_starts_with($key, 'payment_') ? 'payment' : 'general',
                is_numeric($adminId) ? (int) $adminId : null
            );
        }
    }
}
