<?php

declare(strict_types=1);

return [
    'mailbox_address' => 'contact@mgfamilysboats.fr',
    'mailer' => env('MAIL_MAILER', 'smtp'),
    'host' => env('SMTP_HOST', env('MAIL_HOST', 'localhost')),
    'port' => (int) env('SMTP_PORT', env('MAIL_PORT', 587)),
    'username' => env('SMTP_USERNAME', env('MAIL_USERNAME', '')),
    'password' => env('SMTP_PASSWORD', env('MAIL_PASSWORD', '')),
    'encryption' => env('SMTP_ENCRYPTION', env('MAIL_ENCRYPTION', 'tls')),
    'from' => [
        'address' => 'contact@mgfamilysboats.fr',
        'name' => env('MAIL_FROM_NAME', "MG FAMILY'S BOATS"),
    ],
    'admin_address' => 'contact@mgfamilysboats.fr',
    'mailbox' => [
        'host' => env('MAILBOX_IMAP_HOST', env('MAIL_HOST', 'mgfamilysboats.fr')),
        'port' => (int) env('MAILBOX_IMAP_PORT', 993),
        'encryption' => env('MAILBOX_IMAP_ENCRYPTION', 'ssl'),
        'username' => env('MAILBOX_IMAP_USERNAME', env('MAIL_USERNAME', 'contact@mgfamilysboats.fr')),
        'password' => env('MAILBOX_IMAP_PASSWORD', env('MAIL_PASSWORD', '')),
    ],
];
