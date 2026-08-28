<?php
require 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
$db = new \PDO("mysql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_NAME']};port={$_ENV['DB_PORT']}", $_ENV['DB_USER'], $_ENV['DB_PASSWORD']);
$stmt = $db->query("DESCRIBE settings");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
