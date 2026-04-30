<?php

declare(strict_types=1);

namespace App\Core;

class Csrf
{
    public static function token(): string
    {
        $key = self::sessionKey();

        if (!Session::has($key)) {
            Session::set($key, bin2hex(random_bytes(32)));
        }

        return (string) Session::get($key);
    }

    public static function validate(?string $token): bool
    {
        if ($token === null || $token === '') {
            return false;
        }

        $stored = (string) Session::get(self::sessionKey(), '');
        return $stored !== '' && hash_equals($stored, $token);
    }

    private static function sessionKey(): string
    {
        return '_csrf_token';
    }
}
