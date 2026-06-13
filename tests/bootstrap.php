<?php
/**
 * PHPUnit bootstrap.
 *
 * Defines the constants the application code expects and loads the
 * Composer autoloader plus helper functions. The database connection is
 * replaced with an in-memory SQLite instance inside the test base class,
 * so no MySQL server is required to run the tests.
 */

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

// Minimal constants normally provided by config/config.php.
if (!defined('APP_DEBUG')) {
    define('APP_DEBUG', true);
}
if (!defined('APP_NAME')) {
    define('APP_NAME', 'MVC Blog System (test)');
}
if (!defined('BASE_URL')) {
    define('BASE_URL', '');
}
if (!defined('POSTS_PER_PAGE')) {
    define('POSTS_PER_PAGE', 10);
}

require BASE_PATH . '/vendor/autoload.php';
