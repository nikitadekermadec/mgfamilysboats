<?php

declare(strict_types=1);

namespace App\Models;

class Availability extends BaseModel
{
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_BLOCKED = 'blocked';
    public const STATUS_RESERVED = 'reserved';
    public const STATUS_UNAVAILABLE = 'unavailable';

    public const MANUAL_STATUSES = [
        self::STATUS_AVAILABLE,
        self::STATUS_BLOCKED,
    ];

    public const LEGACY_BLOCKED_STATUSES = [
        self::STATUS_BLOCKED,
        self::STATUS_UNAVAILABLE,
    ];

    protected string $table = 'availabilities';
}
