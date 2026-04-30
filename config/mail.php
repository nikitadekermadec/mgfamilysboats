<?php

declare(strict_types=1);

return [
    'mailer' => env('MAIL_MAILER', 'smtp'),
    'host' => env('SMTP_HOST', env('MAIL_HOST', 'localhost')),
    'port' => (int) env('SMTP_PORT', env('MAIL_PORT', 587)),
    'username' => env('SMTP_USERNAME', env('MAIL_USERNAME', '')),
    'password' => env('SMTP_PASSWORD', env('MAIL_PASSWORD', '')),
    'encryption' => env('SMTP_ENCRYPTION', env('MAIL_ENCRYPTION', 'tls')),
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'noreply@example.com'),
        'name' => env('MAIL_FROM_NAME', "MG FAMILY'S BOATS"),
    ],
    'admin_address' => env('ADMIN_EMAIL', env('MAIL_ADMIN_ADDRESS', 'contact@example.com')),
];
