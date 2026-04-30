<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Csrf;
use App\Core\Request;

class CsrfMiddleware
{
    public function handle(Request $request): bool
    {
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return true;
        }

        $tokenName = (string) config('app.csrf_token_name', '_csrf_token');
        $token = $request->post($tokenName);

        if (!Csrf::validate(is_string($token) ? $token : null)) {
            http_response_code(419);
            echo '<h1>419 - Session expirée</h1><p>Veuillez rafraîchir la page et réessayer.</p>';
            return false;
        }

        return true;
    }
}
