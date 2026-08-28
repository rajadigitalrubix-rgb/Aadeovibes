<?php
require __DIR__ . '/../config/bootstrap.php';
$db = \AadeoVibes\App\Core\Database::getInstance();

$password = password_hash('Aadeovibes1122334455', PASSWORD_DEFAULT, ['cost' => 12]);

try {
    $db->execute("INSERT IGNORE INTO users (name, email, password, role, status) VALUES ('Admin', 'admin@aadeovibes.com', ?, 'admin', 'active')", [$password]);
    $db->execute("INSERT IGNORE INTO users (name, email, password, role, status) VALUES ('Customer', 'customer@aadeovibes.com', ?, 'customer', 'active')", [$password]);
    echo "Users created.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
