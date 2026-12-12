<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<string, array<string, callable|array>> */
    private array $routes = [];

    public function get(string $uri, callable|array $action): void
    {
        $this->routes['GET'][$this->normalize($uri)] = $action;
    }

    public function dispatch(string $uri): void
    {
        $basePath = parse_url((string) config('app.url', ''), PHP_URL_PATH) ?: '';
        $basePath = rtrim($basePath, '/');

        // When hosted in a subdirectory (e.g. WAMP), remove the public base path
        // before matching application routes.
        if ($basePath !== '' && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath)) ?: '/';
        }

        $path = $this->normalize($uri);
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $action = $this->routes[$method][$path] ?? null;

        if ($action === null) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/resources/views/errors/404.php';
            return;
        }

        if (is_array($action)) {
            [$class, $methodName] = $action;
            (new $class())->{$methodName}();
            return;
        }

        $action();
    }

    private function normalize(string $uri): string
    {
        $path = '/' . trim($uri, '/');
        return $path === '//' ? '/' : $path;
    }
}
