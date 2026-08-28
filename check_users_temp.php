<?php
require __DIR__ . '/config/bootstrap.php';
$db = \AadeoVibes\App\Core\Database::getInstance();
$users = $db->fetchAll('SELECT id, email, role, status FROM users');
header('Content-Type: application/json');
echo json_encode($users);
