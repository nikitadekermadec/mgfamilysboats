<?php

declare(strict_types=1);

namespace App\Core;

class Controller
{
    public function __construct(protected Request $request)
    {
    }

    protected function view(string $view, array $data = []): void
    {
        View::render($view, $data);
    }

    protected function redirect(string $path): never
    {
        Response::redirect($path);
    }
}
