<?php

declare(strict_types=1);

return [
    'password_pepper' => env('SECURITY_PASSWORD_PEPPER', ''),
    'login_max_attempts' => 5,
    'login_lock_minutes' => 15,
];
