<?php
/**
 * Application configuration.
 *
 * Edit the database credentials below to match your environment.
 * When deploying inside a subfolder, set BASE_URL accordingly (e.g. '/blog').
 */

// ----- Database -----
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'mvc_blog_system');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

// ----- Application -----
define('APP_NAME', 'MVC Blog System');
define('POSTS_PER_PAGE', 10);

// Base URL path. Empty when served from the web root (php -S / Apache vhost root).
define('BASE_URL', getenv('BASE_URL') !== false ? getenv('BASE_URL') : '');

// Show detailed errors during development. Set to false in production.
define('APP_DEBUG', true);
