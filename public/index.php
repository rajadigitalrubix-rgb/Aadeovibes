<?php
/**
 * Aadeo Vibes — Application Entry Point
 *
 * All HTTP requests are routed through this single file.
 * This file bootstraps the application and dispatches to the router.
 *
 * Web root: domains/aadeo.digitalrubix.site/public_html/
 */

declare(strict_types=1);

// TEMPORARY: Enable error reporting for debugging 500 error
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// ──────────────────────────────────────────
// Define root paths
// ──────────────────────────────────────────
define('ROOT_PATH',   dirname(__DIR__));
define('APP_PATH',    ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('VIEWS_PATH',  ROOT_PATH . '/views');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('PUBLIC_PATH', __DIR__);

// ──────────────────────────────────────────
// Bootstrap the application
// ──────────────────────────────────────────
require_once CONFIG_PATH . '/bootstrap.php';

// ──────────────────────────────────────────
// Dispatch the request
// ──────────────────────────────────────────
use AadeoVibes\App\Core\Router;

$router = new Router();

require_once ROOT_PATH . '/routes/web.php';
require_once ROOT_PATH . '/routes/admin.php';

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);
