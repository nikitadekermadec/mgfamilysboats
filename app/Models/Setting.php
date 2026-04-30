<?php

declare(strict_types=1);

namespace App\Models;

class Setting extends BaseModel
{
    protected string $table = 'settings';
    protected string $primaryKey = 'setting_key';
}
