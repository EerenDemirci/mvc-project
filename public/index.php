<?php
// Front controller - every request comes through here.

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/config.php';

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

// Autoloader: App\Core\Router -> app/Core/Router.php
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (strpos($class, $prefix) === 0) {
        $path = substr($class, strlen($prefix));
        $file = BASE_PATH . '/app/' . str_replace('\\', '/', $path) . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
});

require BASE_PATH . '/app/Core/helpers.php';

use App\Core\Session;
use App\Core\Router;

Session::start();

$router = new Router();
require BASE_PATH . '/routes/routes.php';
$router->dispatch();

// Old form input only needs to live for one page load.
Session::clearOld();
