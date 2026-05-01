<?php

declare(strict_types=1);

namespace App\Core;

class Session
{
    public static function start(string $name = 'app_session'): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            self::configureCookieParams();
            session_name($name);
            session_start();
        }

        self::cleanupFlash();
        self::enforceSecurity();
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $value = $_SESSION;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    public static function set(string $key, mixed $value): void
    {
        $segments = explode('.', $key);
        $target = &$_SESSION;

        foreach ($segments as $segment) {
            if (!isset($target[$segment]) || !is_array($target[$segment])) {
                $target[$segment] = [];
            }
            $target = &$target[$segment];
        }

        $target = $value;
    }

    public static function has(string $key): bool
    {
        return self::get($key) !== null;
    }

    public static function remove(string $key): void
    {
        $segments = explode('.', $key);
        $target = &$_SESSION;

        while (count($segments) > 1) {
            $segment = array_shift($segments);
            if (!isset($target[$segment]) || !is_array($target[$segment])) {
                return;
            }
            $target = &$target[$segment];
        }

        unset($target[array_shift($segments)]);
    }

    public static function flash(string $key, mixed $value): void
    {
        $_SESSION['_flash'][$key] = $value;
    }

    public static function consumeFlash(string $key, mixed $default = null): mixed
    {
        if (!isset($_SESSION['_flash'][$key])) {
            return $default;
        }

        $value = $_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    public static function putOldInput(array $input): void
    {
        $_SESSION['_old'] = $input;
    }

    public static function clearOldInput(): void
    {
        unset($_SESSION['_old']);
    }

    public static function invalidate(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function regenerate(bool $deleteOldSession = true): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id($deleteOldSession);
        }

        $_SESSION['_meta']['last_regenerated_at'] = time();
    }

    public static function establishAdminSession(array $admin): void
    {
        self::regenerate(true);
        self::set('admin.id', (int) ($admin['id'] ?? 0));
        self::set('admin.name', (string) ($admin['full_name'] ?? ''));
        self::set('admin.email', (string) ($admin['email'] ?? ''));

        $now = time();
        $_SESSION['_meta']['started_at'] = $now;
        $_SESSION['_meta']['last_activity_at'] = $now;
        $_SESSION['_meta']['last_regenerated_at'] = $now;
        $_SESSION['_meta']['fingerprint'] = self::buildFingerprint();
    }

    public static function touch(): void
    {
        $_SESSION['_meta']['last_activity_at'] = time();
    }

    public static function rotateCsrf(): void
    {
        unset($_SESSION['_csrf_token']);
    }

    private static function cleanupFlash(): void
    {
        if (!isset($_SESSION['_flash'])) {
            $_SESSION['_flash'] = [];
        }
    }

    private static function configureCookieParams(): void
    {
        if (!ini_get('session.use_cookies')) {
            return;
        }

        $secure = (bool) config('app.session_secure_cookie', false);
        if (!$secure && isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            $secure = true;
        }

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => (string) config('app.session_samesite', 'Lax'),
        ]);
    }

    private static function enforceSecurity(): void
    {
        if (!isset($_SESSION['_meta']) || !is_array($_SESSION['_meta'])) {
            $_SESSION['_meta'] = [];
        }

        $adminId = (int) self::get('admin.id', 0);

        if ($adminId < 1) {
            return;
        }

        $now = time();
        $idleTimeout = max(1, (int) config('security.session_idle_timeout_minutes', 30)) * 60;
        $absoluteTimeout = max(1, (int) config('security.session_absolute_timeout_minutes', 720)) * 60;
        $regenerateInterval = max(1, (int) config('security.session_regenerate_interval_minutes', 10)) * 60;
        $startedAt = (int) ($_SESSION['_meta']['started_at'] ?? $now);
        $lastActivityAt = (int) ($_SESSION['_meta']['last_activity_at'] ?? $now);
        $lastRegeneratedAt = (int) ($_SESSION['_meta']['last_regenerated_at'] ?? $now);
        $storedFingerprint = (string) ($_SESSION['_meta']['fingerprint'] ?? '');
        $currentFingerprint = self::buildFingerprint();

        if ($storedFingerprint !== '' && !hash_equals($storedFingerprint, $currentFingerprint)) {
            self::invalidate();
            return;
        }

        if (($now - $lastActivityAt) > $idleTimeout || ($now - $startedAt) > $absoluteTimeout) {
            self::invalidate();
            return;
        }

        if (($now - $lastRegeneratedAt) > $regenerateInterval) {
            self::regenerate(true);
            $_SESSION['_meta']['fingerprint'] = $currentFingerprint;
        }

        self::touch();
    }

    private static function buildFingerprint(): string
    {
        $parts = [];

        if ((bool) config('security.session_bind_user_agent', true)) {
            $parts[] = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
        }

        if ((bool) config('security.session_bind_ip_prefix', false)) {
            $parts[] = self::clientIpPrefix((string) ($_SERVER['REMOTE_ADDR'] ?? ''));
        }

        return hash('sha256', implode('|', $parts));
    }

    private static function clientIpPrefix(string $ip): string
    {
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $segments = explode('.', $ip);
            return implode('.', array_slice($segments, 0, 3));
        }

        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            $segments = explode(':', $ip);
            return implode(':', array_slice($segments, 0, 4));
        }

        return '';
    }
}
