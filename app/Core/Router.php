<?php

namespace App\Core;

// Matches the requested URL to a controller action.
// Register specific routes before dynamic ones like /posts/{slug}.
class Router
{
    private $routes = ['GET' => [], 'POST' => []];

    public function get($path, $handler, $middleware = [])
    {
        $this->routes['GET'][$path] = ['handler' => $handler, 'middleware' => $middleware];
    }

    public function post($path, $handler, $middleware = [])
    {
        $this->routes['POST'][$path] = ['handler' => $handler, 'middleware' => $middleware];
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = '/' . trim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        foreach ($this->routes[$method] as $route => $info) {
            // Turn {slug} into a capture group.
            $pattern = '#^' . preg_replace('/\{[a-z_]+\}/', '([^/]+)', $route) . '$#';
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // drop the full match

                foreach ($info['middleware'] as $m) {
                    if ($m === 'auth') {
                        Middleware::requireLogin();
                    } elseif ($m === 'admin') {
                        Middleware::requireAdmin();
                    } elseif ($m === 'guest') {
                        Middleware::guestOnly();
                    }
                }

                $this->call($info['handler'], $matches);
                return;
            }
        }

        $this->notFound();
    }

    private function call($handler, $params)
    {
        list($name, $action) = explode('@', $handler);
        $class = 'App\\Controllers\\' . $name;
        $controller = new $class();
        $controller->$action(...$params);
    }

    private function notFound()
    {
        http_response_code(404);
        $title = 'Page Not Found';
        ob_start();
        require BASE_PATH . '/app/Views/errors/404.php';
        $content = ob_get_clean();
        require BASE_PATH . '/app/Views/layouts/main.php';
    }
}
