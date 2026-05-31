<?php

namespace Core\Http;

/**
 * Router class - resolves URIs to controller actions
 * Single Responsibility: Route resolution only
 */
class Router
{
    private array $routes = [];

    public function register(
        string $method,
        string $uri,
        array $action
    ): self {
        $method = strtoupper($method);
        $this->routes[$method][$uri] = $action;
        return $this;
    }

    public function get(string $uri, array $action): self
    {
        return $this->register('GET', $uri, $action);
    }

    public function post(string $uri, array $action): self
    {
        return $this->register('POST', $uri, $action);
    }

    public function put(string $uri, array $action): self
    {
        return $this->register('PUT', $uri, $action);
    }

    public function delete(string $uri, array $action): self
    {
        return $this->register('DELETE', $uri, $action);
    }

    public function resolve(Request $request): ?array
    {
        $method = $request->getMethod();
        $path = $request->getPath();

        if (isset($this->routes[$method][$path])) {
            return $this->routes[$method][$path];
        }

        // Check for parameterized routes
        return $this->resolveParameterized($method, $path);
    }

    private function resolveParameterized(string $method, string $path): ?array
    {
        if (!isset($this->routes[$method])) {
            return null;
        }

        foreach ($this->routes[$method] as $uri => $action) {
            $pattern = $this->uriToPattern($uri);
            if (preg_match($pattern, $path, $matches)) {
                $params = [];
                foreach ($matches as $key => $value) {
                    if (!is_numeric($key)) {
                        $params[$key] = $value;
                    }
                }
                return array_merge($action, ['params' => $params]);
            }
        }

        return null;
    }

    private function uriToPattern(string $uri): string
    {
        $pattern = preg_replace_callback(
            '/{(\w+)}/',
            fn($matches) => '(?P<' . $matches[1] . '>[^/]+)',
            $uri
        );
        return '#^' . $pattern . '$#';
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }
}
