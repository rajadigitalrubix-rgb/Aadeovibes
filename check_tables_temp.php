<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

define('ROOT_PATH', '/home/u406313474/domains/aadeo.digitalrubix.site/public_html');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('STORAGE_PATH', ROOT_PATH . '/storage');

putenv('DB_HOST=localhost');
putenv('DB_PORT=3306');
putenv('DB_NAME=u406313474_aadeo');
putenv('DB_USER=u406313474_aadeo');
putenv('DB_PASS=Aadeovibes1122334455');
putenv('DB_CHARSET=utf8mb4');

$_ENV['DB_HOST'] = 'localhost';
$_ENV['DB_PORT'] = '3306';
$_ENV['DB_NAME'] = 'u406313474_aadeo';
$_ENV['DB_USER'] = 'u406313474_aadeo';
$_ENV['DB_PASS'] = 'Aadeovibes1122334455';
$_ENV['DB_CHARSET'] = 'utf8mb4';

require '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/config/bootstrap.php';

try {
    $db = \AadeoVibes\App\Core\Database::getInstance();
    $tables = $db->fetchAll('SHOW TABLES');
    echo "TABLES:\n";
    print_r($tables);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
