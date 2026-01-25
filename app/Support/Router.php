<?php

namespace App\Support;

use PDO;

class Router
{
    private array $routes = [];

    public function __construct(private array $config, private PDO $pdo)
    {
    }

    public function get(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->routes['GET'][$path] = ['handler' => $handler, 'middleware' => $middleware];
    }

    public function post(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->routes['POST'][$path] = ['handler' => $handler, 'middleware' => $middleware];
    }

    public function dispatch(string $method, string $path): void
    {
        $routes = $this->routes[$method] ?? [];
        if (!isset($routes[$path])) {
            http_response_code(404);
            echo 'Page not found.';
            return;
        }

        $route = $routes[$path];
        $handler = $route['handler'];

        $pipeline = array_reduce(
            array_reverse($route['middleware']),
            function ($next, $middleware) {
                return function () use ($middleware, $next) {
                    $instance = new $middleware();
                    return $instance->handle($next);
                };
            },
            function () use ($handler) {
                if (is_array($handler)) {
                    [$class, $method] = $handler;
                    $controller = new $class();
                    return $controller->$method();
                }

                return $handler();
            }
        );

        $pipeline();
    }

    public function config(): array
    {
        return $this->config;
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }
}
