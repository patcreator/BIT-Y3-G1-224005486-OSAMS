<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Clean HTTP Router supporting GET/POST, named route parameters, and Middleware chains.
 */
class Router
{
    private array $routes = [];

    public function get(string $uri, array $action, array $middleware = []): void
    {
        $this->addRoute('GET', $uri, $action, $middleware);
    }

    public function post(string $uri, array $action, array $middleware = []): void
    {
        $this->addRoute('POST', $uri, $action, $middleware);
    }

    private function addRoute(string $method, string $uri, array $action, array $middleware): void
    {
        $normalized = '/' . trim($uri, '/');
        if ($normalized === '//') {
            $normalized = '/';
        }

        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $normalized);
        $regex = '#^' . $pattern . '$#';

        $this->routes[] = [
            'method'     => strtoupper($method),
            'uri'        => $normalized,
            'regex'      => $regex,
            'action'     => $action,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(string $method, string $requestUri): void
    {
        $method = strtoupper($method);
        $path = parse_url($requestUri, PHP_URL_PATH) ?: '/';

        // Strip base path if hosted under a subdirectory (e.g. XAMPP /online-school-alumni/public)
        $basePath = base_url_path();
        if ($basePath !== '' && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath)) ?: '/';
        }
        if ($path === '/index.php') {
            $path = '/';
        } elseif (str_starts_with($path, '/index.php/')) {
            $path = substr($path, strlen('/index.php')) ?: '/';
        }

        $normalized = '/' . trim($path, '/');
        if ($normalized === '//') {
            $normalized = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['regex'], $normalized, $matches)) {
                // Execute middleware chain
                foreach ($route['middleware'] as $mwSpec) {
                    $this->runMiddleware($mwSpec);
                }

                [$controllerClass, $methodName] = $route['action'];
                if (!class_exists($controllerClass)) {
                    throw new RuntimeException("Controller class not found: {$controllerClass}");
                }

                $controller = new $controllerClass();
                if (!method_exists($controller, $methodName)) {
                    throw new RuntimeException("Controller method not found: {$controllerClass}::{$methodName}");
                }

                $params = [];
                foreach ($matches as $key => $val) {
                    if (is_string($key)) {
                        $params[] = $val;
                    }
                }

                call_user_func_array([$controller, $methodName], $params);
                return;
            }
        }

        http_response_code(404);
        if (is_ajax_request()) {
            json_response(['success' => false, 'message' => 'Requested endpoint not found.'], 404);
        }
        View::render('public/error_404', ['pageTitle' => 'Page Not Found'], 'public');
    }

    private function runMiddleware(string|array $mwSpec): void
    {
        if (is_string($mwSpec)) {
            $mwClass = $mwSpec;
            $args = [];
        } else {
            $mwClass = $mwSpec[0];
            $args = array_slice($mwSpec, 1);
        }

        $instance = new $mwClass();
        $instance->handle(...$args);
    }
}
