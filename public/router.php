<?php
/**
 * Router script for the PHP built-in web server.
 *
 * Usage: php -S localhost:8000 -t public public/router.php
 *
 * Serves existing static files (CSS/JS/images) directly and routes every
 * other request through the front controller (index.php).
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

if ($uri !== '/' && is_file(__DIR__ . $uri)) {
    return false; // Let the built-in server serve the file as-is.
}

require __DIR__ . '/index.php';
