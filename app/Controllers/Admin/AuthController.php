<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->view('admin/auth/login', [
            'pageTitle' => 'Connexion admin',
        ]);
    }

    public function login(): void
    {
        $input = $this->request->only(['email', 'password']);

        $validation = Validator::validate($input, [
            'email' => 'required|email|max:190',
            'password' => 'required|min:3|max:255',
        ]);

        if (!$validation['valid']) {
            Session::putOldInput(['email' => $input['email']]);
            Session::flash('error', 'Identifiants invalides.');
            $this->redirect('/admin/login');
        }

        $authenticated = (new AuthService())->attempt((string) $input['email'], (string) $input['password']);

        if (!$authenticated) {
            Session::putOldInput(['email' => $input['email']]);
            Session::flash('error', 'Email ou mot de passe incorrect.');
            $this->redirect('/admin/login');
        }

        Session::clearOldInput();
        $this->redirect('/admin');
    }

    public function logout(): void
    {
        (new AuthService())->logout();
        $this->redirect('/admin/login');
    }
}
