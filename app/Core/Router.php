<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        // TODO 1: store the handler in $this->routes['GET'][$path]
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, callable $handler): void
    {
        // TODO 2: same for POST
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $method, string $path): bool
    {
        // TODO 3: if there is no handler for $method and $path, return false;
        //         otherwise call it and return true
        if (!isset($this->routes[$method][$path])){
            return false;
        }

        $handler = $this->routes[$method][$path];
        $handler();
        return true;
    }
}
