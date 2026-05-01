<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Session;

class AdminAuthMiddleware
{
    public function handle(Request $request): bool
    {
        if (!Session::has('admin.id')) {
            Session::flash('error', 'Connexion administrateur requise.');
            header('Location: /admin/login');
            return false;
        }

        Session::touch();

        return true;
    }
}
