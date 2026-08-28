<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

$_SERVER['REQUEST_URI'] = '/admin';
$_SERVER['REQUEST_METHOD'] = 'GET';

require '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/config/bootstrap.php';

$_SESSION['user_id'] = 4; // admin user id from our seed
$_SESSION['user_role'] = 'admin';

try {
    $controller = new \AadeoVibes\App\Controllers\Admin\DashboardController();
    $controller->index();
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine();
}
