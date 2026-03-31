<?php

class Router
{
    private array $routes = [];
    private array $regexCache = []; // Cache des patterns compilés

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

    public function match(string|array $methods, string $pattern, callable $callback): void
    {
        $methods = is_array($methods) ? $methods : [$methods];
        foreach ($methods as $method) {
            $this->add($method, $pattern, $callback);
        }
    }

    public function dispatch(Request $request, callable $notFoundCallback = null): void
    {
        $uri = $request->getUri();
        $method = $request->getMethod();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = $this->getCompiledRegex($route['pattern']);

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                call_user_func_array($route['callback'], $matches);
                return;
            }
        }

        // Callback pour 404 personnalisée
        if ($notFoundCallback) {
            call_user_func($notFoundCallback, $request);
        } else {
            http_response_code(404);
            if (defined('VIEW_PATH')) {
                require VIEW_PATH . '/pages/404.php';
            } else {
                echo '404 - Page not found';
            }
        }
    }

    /**
     * Récupère le regex compilé avec cache
     */
    private function getCompiledRegex(string $pattern): string
    {
        if (!isset($this->regexCache[$pattern])) {
            $this->regexCache[$pattern] = $this->convertToRegex($pattern);
        }
        return $this->regexCache[$pattern];
    }

    /**
     * Compile un pattern en regex
     */
    private function convertToRegex(string $pattern): string
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([a-zA-Z0-9_-]+)', $pattern);
        return '#^' . $pattern . '$#';
    }

    /**
     * Récupère toutes les routes enregistrées (debug)
     */
    public function getRoutes(): array
    {
        return $this->routes;
    }

    /**
     * Récupère le nombre de routes enregistrées
     */
    public function count(): int
    {
        return count($this->routes);
    }
}
