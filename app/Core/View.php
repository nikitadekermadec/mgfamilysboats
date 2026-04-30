<?php

declare(strict_types=1);

namespace App\Core;

class View
{
    public static function render(string $view, array $data = []): void
    {
        $view = str_replace('.', '/', $view);
        $file = VIEW_PATH . '/' . ltrim($view, '/') . '.php';

        if (!is_file($file)) {
            throw new \RuntimeException(sprintf('View not found: %s', $view));
        }

        extract($data, EXTR_SKIP);
        require $file;
    }
}
