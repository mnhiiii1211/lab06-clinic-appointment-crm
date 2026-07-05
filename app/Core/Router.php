<?php
class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $method, string $path, array $container): void
    {
        if (isset($this->routes[$method][$path])) {
            [$class, $action] = $this->routes[$method][$path];
            if (!isset($container[$class])) {
                throw new RuntimeException("Controller not registered: {$class}");
            }
            $container[$class]->{$action}();
            return;
        }

        if ($this->pathExists($path)) {
            http_response_code(405);
            render('errors/405', [
                'title' => '405 Method Not Allowed',
                'method' => $method,
                'allowed' => implode(', ', $this->allowedMethods($path)),
            ]);
            return;
        }

        http_response_code(404);
        render('errors/404', ['title' => '404 Not Found']);
    }

    private function pathExists(string $path): bool
    {
        foreach ($this->routes as $methodRoutes) {
            if (array_key_exists($path, $methodRoutes)) {
                return true;
            }
        }
        return false;
    }

    private function allowedMethods(string $path): array
    {
        $methods = [];
        foreach ($this->routes as $method => $methodRoutes) {
            if (array_key_exists($path, $methodRoutes)) {
                $methods[] = $method;
            }
        }
        return $methods;
    }
}
