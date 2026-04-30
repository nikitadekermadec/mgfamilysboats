<?php

declare(strict_types=1);

namespace App\Core;

use Closure;

class Router
{
    private array $routes = [];

    public function get(string $path, mixed $handler, array $middlewares = []): void
    {
        $this->add(['GET'], $path, $handler, $middlewares);
    }

    public function post(string $path, mixed $handler, array $middlewares = []): void
    {
        $this->add(['POST'], $path, $handler, $middlewares);
    }

    public function add(array $methods, string $path, mixed $handler, array $middlewares = []): void
    {
        $normalizedPath = $this->normalizePath($path);

        $this->routes[] = [
            'methods' => $methods,
            'path' => $normalizedPath,
            'pattern' => $this->toRegex($normalizedPath),
            'handler' => $handler,
            'middlewares' => $middlewares,
        ];
    }

    public function dispatch(Request $request): void
    {
        $requestPath = $this->normalizePath($request->path());
        $requestMethod = $request->method();

        foreach ($this->routes as $route) {
            if (!in_array($requestMethod, $route['methods'], true)) {
                continue;
            }

            if (!preg_match($route['pattern'], $requestPath, $matches)) {
                continue;
            }

            $params = array_values(array_filter(
                $matches,
                static fn ($key): bool => is_string($key),
                ARRAY_FILTER_USE_KEY
            ));

            if (!$this->runMiddlewares($route['middlewares'], $request)) {
                return;
            }

            $result = $this->invokeHandler($route['handler'], $request, $params);
            if (is_string($result)) {
                echo $result;
            }

            return;
        }

        http_response_code(404);
        echo '<h1>404 - Page non trouvée</h1>';
    }

    private function runMiddlewares(array $middlewares, Request $request): bool
    {
        foreach ($middlewares as $middlewareClass) {
            $middleware = new $middlewareClass();
            $result = $middleware->handle($request);

            if ($result === false) {
                return false;
            }
        }

        return true;
    }

    private function invokeHandler(mixed $handler, Request $request, array $params): mixed
    {
        if ($handler instanceof Closure || is_callable($handler)) {
            return $handler($request, ...$params);
        }

        if (is_array($handler) && count($handler) === 2) {
            [$controllerClass, $method] = $handler;
            $controller = new $controllerClass($request);
            return $controller->{$method}(...$params);
        }

        throw new \RuntimeException('Invalid route handler definition.');
    }

    private function normalizePath(string $path): string
    {
        $normalized = '/' . trim($path, '/');
        return $normalized === '//' ? '/' : $normalized;
    }

    private function toRegex(string $path): string
    {
        if ($path === '/') {
            return '#^/$#';
        }

        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_-]*)\}#', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }
}
