<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = 'localhost';
$db   = 'u406313474_aadeo';
$user = 'u406313474_aadeo';
$pass = 'Aadeovibes1122334455';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     $cols = [
         "material VARCHAR(200) NULL",
         "care_instructions TEXT NULL",
         "weight DECIMAL(8,2) NULL",
         "tax_rate DECIMAL(5,2) NOT NULL DEFAULT 0.00",
         "is_featured TINYINT(1) NOT NULL DEFAULT 0",
         "is_new_arrival TINYINT(1) NOT NULL DEFAULT 0",
         "is_best_seller TINYINT(1) NOT NULL DEFAULT 0",
         "badge VARCHAR(50) NULL",
         "seo_title VARCHAR(255) NULL",
         "seo_description VARCHAR(500) NULL"
     ];
     
     foreach ($cols as $col) {
         try {
             $pdo->exec("ALTER TABLE products ADD COLUMN $col");
             echo "Added $col\n";
         } catch(Exception $e) {
             echo "Skipped $col: " . $e->getMessage() . "\n";
         }
     }
     echo "Done products schema.\n";
} catch (\PDOException $e) {
     echo "Connection failed: " . $e->getMessage();
}
