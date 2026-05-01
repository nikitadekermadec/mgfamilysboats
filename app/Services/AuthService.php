<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Csrf;
use App\Core\Session;
use App\Repositories\AdminRepository;

class AuthService
{
    public function __construct(private readonly AdminRepository $adminRepository = new AdminRepository())
    {
    }

    public function attempt(string $email, string $password): bool
    {
        $normalizedEmail = strtolower(trim($email));
        $admin = $this->adminRepository->findByEmail($normalizedEmail);

        if (!$admin || (int) $admin['is_active'] !== 1) {
            $this->recordFailedAttempt($normalizedEmail);
            return false;
        }

        if ($this->isLocked($normalizedEmail)) {
            return false;
        }

        $pepper = (string) config('security.password_pepper', '');
        $candidate = $password . $pepper;

        if (!password_verify($candidate, (string) $admin['password_hash'])) {
            $this->recordFailedAttempt($normalizedEmail);
            return false;
        }

        $this->clearFailedAttempts($normalizedEmail);
        Session::establishAdminSession($admin);
        Csrf::rotate();

        $this->adminRepository->updateById((int) $admin['id'], [
            'last_login_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return true;
    }

    public function logout(): void
    {
        Csrf::rotate();
        Session::invalidate();
    }

    public function isLocked(string $email): bool
    {
        $key = $this->attemptsKey($email);
        $attempts = Session::get($key, []);

        if (!is_array($attempts)) {
            return false;
        }

        $lockedUntil = (int) ($attempts['locked_until'] ?? 0);

        if ($lockedUntil !== 0 && $lockedUntil > time()) {
            return true;
        }

        if ($lockedUntil !== 0 && $lockedUntil <= time()) {
            Session::remove($key);
        }

        return false;
    }

    public function lockRemainingSeconds(string $email): int
    {
        $attempts = Session::get($this->attemptsKey($email), []);
        if (!is_array($attempts)) {
            return 0;
        }

        return max(0, (int) ($attempts['locked_until'] ?? 0) - time());
    }

    private function recordFailedAttempt(string $email): void
    {
        $key = $this->attemptsKey($email);
        $maxAttempts = max(1, (int) config('security.login_max_attempts', 5));
        $lockSeconds = max(1, (int) config('security.login_lock_minutes', 15)) * 60;
        $attempts = Session::get($key, []);

        if (!is_array($attempts)) {
            $attempts = [];
        }

        $count = (int) ($attempts['count'] ?? 0) + 1;
        $data = [
            'count' => $count,
            'last_failed_at' => time(),
        ];

        if ($count >= $maxAttempts) {
            $data['locked_until'] = time() + $lockSeconds;
        }

        Session::set($key, $data);
    }

    private function clearFailedAttempts(string $email): void
    {
        Session::remove($this->attemptsKey($email));
    }

    private function attemptsKey(string $email): string
    {
        return '_auth.login_attempts.' . hash('sha256', strtolower(trim($email)));
    }
}
