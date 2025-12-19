<?php

declare(strict_types=1);

namespace Core;

class Router {
    private array $routes;
    private array $params;

    public function __construct(array $routes = [], array $params = []) {
        $this->routes = $routes;
        $this->params = $params;
    }

    public function getRoutes(): array {
        return $this->routes;
    }

    public function getParams(): array {
        return $this->params;
    }

    public function add(string $method, string $route, array $params): void {
        $this->routes[] = [
            'method' => strtoupper($method),
            'route' => $route,
            'params' => $params
        ];
    }

    public function matchRoutes(array $url): bool {
        foreach($this->routes as $route) {
            if($route['method'] !== $url['HTTP']) {
                continue;
            }
            $pattern = str_replace(['{id}', '/'], ['([0-9]+)','\/'], $route['route']);
            $pattern = '/^' . $pattern . '$/';;
            if (preg_match($pattern, $url['path'], $matches)) {
                $this->params = $route['params'];
                if (isset($matches[1])) {
                    $this->params['id'] = (int)$matches[1];
                }
                return true;
            }
        }
        return false;
    }
}