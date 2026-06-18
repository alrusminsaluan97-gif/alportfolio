<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<string, array<string, array{0: class-string, 1: string}>> */
    private array $routes = [];

    public function get(string $uri, array $action): void
    {
        $this->add('GET', $uri, $action);
    }

    public function post(string $uri, array $action): void
    {
        $this->add('POST', $uri, $action);
    }

    private function add(string $method, string $uri, array $action): void
    {
        $this->routes[$method][rtrim($uri, '/') ?: '/'] = $action;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);
        $path = rtrim((string) $path, '/') ?: '/';

        $action = $this->routes[$method][$path] ?? null;
        if ($action === null) {
            http_response_code(404);
            echo 'Page not found.';
            return;
        }

        [$class, $handler] = $action;
        (new $class())->{$handler}();
    }
}
