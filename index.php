<?php
/**
 * Aadeo Vibes — Root Entry Point
 * Deployed to: public_html/index.php
 * This file is the web-root entry point for Hostinger.
 */

declare(strict_types=1);

// ROOT_PATH is this directory (public_html/) because index.php is deployed here
define('ROOT_PATH',    __DIR__);
define('APP_PATH',     ROOT_PATH . '/app');
define('CONFIG_PATH',  ROOT_PATH . '/config');
define('VIEWS_PATH',   ROOT_PATH . '/views');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('PUBLIC_PATH',  ROOT_PATH . '/public');

// Bootstrap the application
require_once CONFIG_PATH . '/bootstrap.php';

// Dispatch the request
use AadeoVibes\App\Core\Router;

$router = new Router();

require_once ROOT_PATH . '/routes/web.php';
require_once ROOT_PATH . '/routes/admin.php';

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);
