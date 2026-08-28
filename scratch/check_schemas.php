<?php
define('ROOT_PATH', __DIR__ . '/public_html');
define('APP_PATH',     ROOT_PATH . '/app');
define('CONFIG_PATH',  ROOT_PATH . '/config');
define('VIEWS_PATH',   ROOT_PATH . '/views');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('PUBLIC_PATH',  ROOT_PATH . '/public');
require_once CONFIG_PATH . '/bootstrap.php';
$db = AadeoVibes\App\Core\Database::getInstance();

$tables = ['reviews'];
foreach ($tables as $t) {
    try {
        $rows = $db->fetchAll("DESCRIBE $t");
        echo "\n--- $t ---\n";
        foreach ($rows as $r) {
            echo $r['Field'] . " (" . $r['Type'] . ")\n";
        }
    } catch(Exception $e) {
        echo "Error on $t\n";
    }
}
