<?php

class Router
{
    private array $routes = [];

    public function add(string $method, string $pattern, callable $callback): void
    {
        $this->routes[] = [
            'method'   => strtoupper($method),
            'pattern'  => $pattern,
            'callback' => $callback
        ];
    }

    public function get(string $pattern, callable $callback): void
    {
        $this->add('GET', $pattern, $callback);
    }

    public function post(string $pattern, callable $callback): void
    {
        $this->add('POST', $pattern, $callback);
    }

    public function dispatch(string $uri, string $method): void
    {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = $this->convertToRegex($route['pattern']);

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                call_user_func_array($route['callback'], $matches);
                return;
            }
        }

        http_response_code(404);
        require TEMPLATE_PATH . '/pages/404.php';
    }

    private function convertToRegex(string $pattern): string
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([a-zA-Z0-9_-]+)', $pattern);
        return '#^' . $pattern . '$#';
    }
}
