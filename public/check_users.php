<?php
require __DIR__ . '/../config/bootstrap.php';
$db = \AadeoVibes\App\Core\Database::getInstance();
$users = $db->fetchAll("SELECT id, name, email, status, role FROM users");
header('Content-Type: application/json');
echo json_encode($users);
