<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define('ROOT_PATH',    __DIR__);
define('APP_PATH',     ROOT_PATH . '/app');
define('CONFIG_PATH',  ROOT_PATH . '/config');
define('VIEWS_PATH',   ROOT_PATH . '/views');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('PUBLIC_PATH',  ROOT_PATH . '/public');

require_once CONFIG_PATH . '/bootstrap.php';
require_once CONFIG_PATH . '/database.php';

use AadeoVibes\App\Core\Database;

try {
    $db = Database::getInstance();
    $sql = "
    ALTER TABLE `products` ADD COLUMN `important_notes` JSON NULL AFTER `sku`;
    ";
    
    $pdo = $db->getConnection();
    $pdo->exec($sql);

    $sql2 = "
    ALTER TABLE `categories` 
        ADD COLUMN `show_in_collections` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_active`,
        ADD COLUMN `show_in_offers` TINYINT(1) NOT NULL DEFAULT 0 AFTER `show_in_collections`,
        ADD COLUMN `show_in_best_sellers` TINYINT(1) NOT NULL DEFAULT 0 AFTER `show_in_offers`;
    ";
    $pdo->exec($sql2);

    $sql3 = "
    CREATE TABLE IF NOT EXISTS `testimonials` (
        `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `name`        VARCHAR(100) NOT NULL,
        `image_url`   VARCHAR(500) NULL,
        `rating`      DECIMAL(3,2) NOT NULL DEFAULT 5.00,
        `review_text` TEXT NOT NULL,
        `is_active`   TINYINT(1) NOT NULL DEFAULT 1,
        `sort_order`  INT NOT NULL DEFAULT 0,
        `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX `idx_active` (`is_active`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    $pdo->exec($sql3);

    echo 'Migration successful.';
} catch (\Throwable $e) {
    echo 'Migration failed: ' . $e->getMessage();
}
