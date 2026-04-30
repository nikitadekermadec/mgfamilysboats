<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', "MG FAMILY'S BOATS"),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', ''),
    'timezone' => env('APP_TIMEZONE', 'America/Guadeloupe'),
    'csrf_token_name' => env('CSRF_TOKEN_NAME', '_csrf_token'),
    'session_name' => env('SESSION_NAME', 'mg_family_boats_session'),
    'uploads' => [
        'max_size' => (int) env('UPLOAD_MAX_SIZE', 5242880),
        'allowed_extensions' => explode(',', (string) env('UPLOAD_ALLOWED_EXTENSIONS', 'jpg,jpeg,png,webp')),
    ],
];
