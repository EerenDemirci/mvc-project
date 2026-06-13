<?php

namespace App\Core;

// Base controller. Renders views inside a layout and has a few shortcuts.
class Controller
{
    // Render a view (e.g. "posts.index") inside a layout.
    protected function view($view, $data = [], $layout = 'main')
    {
        extract($data);

        $viewFile = BASE_PATH . '/app/Views/' . str_replace('.', '/', $view) . '.php';

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require BASE_PATH . '/app/Views/layouts/' . $layout . '.php';
    }

    protected function redirect($path)
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function back()
    {
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url('/')));
        exit;
    }

    protected function requireLogin()
    {
        Middleware::requireLogin();
    }

    protected function requireAdmin()
    {
        Middleware::requireAdmin();
    }

    protected function verifyCsrf()
    {
        Csrf::check();
    }
}
