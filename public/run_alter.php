<?php
require __DIR__ . '/../vendor/autoload.php';
$db = \AadeoVibes\App\Core\Database::getInstance();

try {
    $db->query("ALTER TABLE current_offers ADD COLUMN category_id INT UNSIGNED DEFAULT NULL AFTER title");
    echo "Added category_id\n";
} catch(Exception $e) { echo $e->getMessage() . "\n"; }

try {
    $db->query("ALTER TABLE current_offers ADD COLUMN product_id INT UNSIGNED DEFAULT NULL AFTER category_id");
    echo "Added product_id\n";
} catch(Exception $e) { echo $e->getMessage() . "\n"; }
