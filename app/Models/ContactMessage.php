<?php

declare(strict_types=1);

namespace App\Models;

class ContactMessage extends BaseModel
{
    public const STATUS_NEW = 'new';
    public const STATUS_PROCESSED = 'processed';
    public const STATUS_ARCHIVED = 'archived';

    protected string $table = 'contact_messages';
}
