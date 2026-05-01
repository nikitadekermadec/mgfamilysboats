<?php

declare(strict_types=1);

return [
    'password_pepper' => env('SECURITY_PASSWORD_PEPPER', ''),
    'login_max_attempts' => 5,
    'login_lock_minutes' => 15,
    'session_idle_timeout_minutes' => (int) env('SESSION_IDLE_TIMEOUT_MINUTES', 30),
    'session_absolute_timeout_minutes' => (int) env('SESSION_ABSOLUTE_TIMEOUT_MINUTES', 720),
    'session_regenerate_interval_minutes' => (int) env('SESSION_REGENERATE_INTERVAL_MINUTES', 10),
    'session_bind_user_agent' => (bool) env('SESSION_BIND_USER_AGENT', true),
    'session_bind_ip_prefix' => (bool) env('SESSION_BIND_IP_PREFIX', false),
];
