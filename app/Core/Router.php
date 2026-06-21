<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, array $action): void
    {
        $this->routes['GET'][$path] = $action;
    }

    public function post(string $path, array $action): void
    {
        $this->routes['POST'][$path] = $action;
    }

    public function dispatch(string $httpMethod, string $uri): void
    {
        $path = $this->normalizePath($uri);
        $action = $this->routes[$httpMethod][$path] ?? null;

        if ($action === null) {
            http_response_code(404);
            echo 'Página não encontrada.';
            return;
        }

        [$controllerClass, $controllerMethod] = $action;
        $controller = new $controllerClass();
        $controller->$controllerMethod();
    }

    private function normalizePath(string $uri): string
    {
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $uriWithoutBase = str_starts_with($uri, $basePath)
            ? substr($uri, strlen($basePath))
            : $uri;

        $path = '/' . ltrim($uriWithoutBase, '/');

        return $path === '/' ? $path : rtrim($path, '/');
    }
}
