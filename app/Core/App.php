<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

class App
{
    public function __construct(private readonly Router $router)
    {
    }

    public function run(): void
    {
        try {
            $request = new Request();
            $this->router->dispatch($request);
        } catch (Throwable $e) {
            logger('error', $e->getMessage(), ['trace' => $e->getTraceAsString()]);

            if ((bool) config('app.debug', false) === true) {
                http_response_code(500);
                echo '<h1>Application Error</h1>';
                echo '<pre>' . e($e->getMessage()) . "\n" . e($e->getTraceAsString()) . '</pre>';
                return;
            }

            http_response_code(500);
            echo '<h1>Une erreur est survenue.</h1>';
        }
    }
}
