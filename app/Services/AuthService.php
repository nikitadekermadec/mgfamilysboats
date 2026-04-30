<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Session;
use App\Repositories\AdminRepository;

class AuthService
{
    public function __construct(private readonly AdminRepository $adminRepository = new AdminRepository())
    {
    }

    public function attempt(string $email, string $password): bool
    {
        $admin = $this->adminRepository->findByEmail($email);

        if (!$admin || (int) $admin['is_active'] !== 1) {
            return false;
        }

        $pepper = (string) config('security.password_pepper', '');
        $candidate = $password . $pepper;

        if (!password_verify($candidate, (string) $admin['password_hash'])) {
            return false;
        }

        Session::set('admin.id', (int) $admin['id']);
        Session::set('admin.name', (string) $admin['full_name']);
        Session::set('admin.email', (string) $admin['email']);

        $this->adminRepository->updateById((int) $admin['id'], [
            'last_login_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return true;
    }

    public function logout(): void
    {
        Session::invalidate();
    }
}
