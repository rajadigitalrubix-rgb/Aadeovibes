<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

define('ROOT_PATH',   __DIR__);
define('APP_PATH',    ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('VIEWS_PATH',  ROOT_PATH . '/views');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('PUBLIC_PATH', __DIR__);

require_once CONFIG_PATH . '/bootstrap.php';

use AadeoVibes\App\Core\Database;

try {
    $db = Database::getInstance();
    
    $sql = "CREATE TABLE IF NOT EXISTS `testimonials` (
      `id` int NOT NULL AUTO_INCREMENT,
      `name` varchar(255) NOT NULL,
      `image_url` varchar(255) DEFAULT NULL,
      `rating` decimal(3,1) NOT NULL DEFAULT '5.0',
      `review_text` text NOT NULL,
      `is_active` tinyint(1) NOT NULL DEFAULT '1',
      `sort_order` int NOT NULL DEFAULT '0',
      `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
      `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;";
    
    $db->execute($sql);
    echo "Testimonials table created successfully!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
