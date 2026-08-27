<?php
declare(strict_types=1);

namespace AadeoVibes\App\Core;

/**
 * Router
 *
 * Simple front-controller router.
 * Routes are registered in routes/web.php and routes/admin.php.
 */
class Router
{
    private array $routes = [];

    /**
     * Register a GET route.
     */
    public function get(string $path, string|callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    /**
     * Register a POST route.
     */
    public function post(string $path, string|callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    /**
     * Register a PUT route.
     */
    public function put(string $path, string|callable $handler): void
    {
        $this->addRoute('PUT', $path, $handler);
    }

    /**
     * Register a DELETE route.
     */
    public function delete(string $path, string|callable $handler): void
    {
        $this->addRoute('DELETE', $path, $handler);
    }

    private function addRoute(string $method, string $path, string|callable $handler): void
    {
        $this->routes[] = [
            'method'  => strtoupper($method),
            'path'    => $path,
            'handler' => $handler,
            'pattern' => $this->pathToPattern($path),
        ];
    }

    /**
     * Convert a route path like /products/{id} into a regex pattern.
     */
    private function pathToPattern(string $path): string
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    /**
     * Dispatch the request to the matching route handler.
     */
    public function dispatch(string $method, string $uri): void
    {
        // Normalize URI — remove trailing slash except root
        $uri = $uri !== '/' ? rtrim($uri, '/') : $uri;

        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method)) {
                continue;
            }

            if (preg_match($route['pattern'], $uri, $matches)) {
                // Extract named params
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                $this->callHandler($route['handler'], $params);
                return;
            }
        }

        // No route matched
        $this->sendNotFound();
    }

    /**
     * Call the route handler.
     * Handler can be "ControllerClass@method" or a callable.
     */
    private function callHandler(string|callable $handler, array $params): void
    {
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
            return;
        }

        if (is_string($handler) && str_contains($handler, '@')) {
            [$class, $method] = explode('@', $handler, 2);

            if (!class_exists($class)) {
                error_log("Router: Controller class not found: $class");
                $this->sendServerError();
                return;
            }

            $controller = new $class();

            if (!method_exists($controller, $method)) {
                error_log("Router: Method not found: $class::$method");
                $this->sendNotFound();
                return;
            }

            call_user_func_array([$controller, $method], $params);
            return;
        }

        $this->sendServerError();
    }

    private function sendNotFound(): void
    {
        http_response_code(404);
        // TODO: render 404 view when views are built
        echo '<h1>404 — Page Not Found</h1>';
    }

    private function sendServerError(): void
    {
        http_response_code(500);
        echo '<h1>500 — Server Error</h1>';
    }
}
