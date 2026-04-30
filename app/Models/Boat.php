<?php

declare(strict_types=1);

namespace App\Models;

class Boat extends BaseModel
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_MAINTENANCE = 'maintenance';

    protected string $table = 'boats';
}
