<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

define('ROOT_PATH',    '/home/u406313474/domains/aadeo.digitalrubix.site/public_html');
define('APP_PATH',     ROOT_PATH . '/app');
define('CONFIG_PATH',  ROOT_PATH . '/config');
define('VIEWS_PATH',   ROOT_PATH . '/views');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('PUBLIC_PATH',  ROOT_PATH . '/public');

$_SERVER['REQUEST_URI'] = '/admin';
$_SERVER['REQUEST_METHOD'] = 'GET';

require CONFIG_PATH . '/bootstrap.php';

$_SESSION['user_id'] = 4;
$_SESSION['user_role'] = 'admin';

try {
    $controller = new \AadeoVibes\App\Controllers\Admin\DashboardController();
    $controller->index();
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine();
}
