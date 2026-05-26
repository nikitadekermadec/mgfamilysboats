<?php

declare(strict_types=1);

namespace App\Models;

class Reservation extends BaseModel
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_COMPLETED = 'completed';

    public const PAYMENT_METHOD_BANK_TRANSFER = 'bank_transfer';
    public const PAYMENT_METHOD_SUMUP_LINK = 'sumup_link';
    public const PAYMENT_METHOD_PAYMENT_LINK = 'payment_link';

    public const PAYMENT_METHODS = [
        self::PAYMENT_METHOD_BANK_TRANSFER,
        self::PAYMENT_METHOD_SUMUP_LINK,
        self::PAYMENT_METHOD_PAYMENT_LINK,
    ];

    public const PAYMENT_STATUS_PENDING = 'pending';
    public const PAYMENT_STATUS_REQUEST_SENT = 'request_sent';
    public const PAYMENT_STATUS_PAID = 'paid';
    public const PAYMENT_STATUS_REFUNDED = 'refunded';

    public const PAYMENT_STATUSES = [
        self::PAYMENT_STATUS_PENDING,
        self::PAYMENT_STATUS_REQUEST_SENT,
        self::PAYMENT_STATUS_PAID,
        self::PAYMENT_STATUS_REFUNDED,
    ];

    public const ACTIVE_SLOT_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_CONFIRMED,
        self::STATUS_COMPLETED,
    ];

    public const RELEASING_STATUSES = [
        self::STATUS_REJECTED,
        self::STATUS_CANCELLED,
    ];

    public const TERMINAL_STATUSES = [
        self::STATUS_REJECTED,
        self::STATUS_CANCELLED,
        self::STATUS_COMPLETED,
    ];

    public const ALLOWED_TRANSITIONS = [
        self::STATUS_PENDING => [
            self::STATUS_CONFIRMED,
            self::STATUS_REJECTED,
            self::STATUS_CANCELLED,
        ],
        self::STATUS_CONFIRMED => [
            self::STATUS_CANCELLED,
            self::STATUS_COMPLETED,
        ],
        self::STATUS_REJECTED => [],
        self::STATUS_CANCELLED => [],
        self::STATUS_COMPLETED => [],
    ];

    protected string $table = 'reservations';
}
