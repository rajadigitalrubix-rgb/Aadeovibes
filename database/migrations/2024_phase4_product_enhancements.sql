-- ============================================================
-- Aadeo Vibes — Phase 4 Database Migration
-- Adds product important_notes, testimonials, and category flags
-- ============================================================

-- Add JSON important_notes column to products table
ALTER TABLE `products` ADD COLUMN `important_notes` JSON NULL AFTER `sku`;

-- Add homepage display flags to categories table
ALTER TABLE `categories` 
    ADD COLUMN `show_in_collections` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_active`,
    ADD COLUMN `show_in_offers` TINYINT(1) NOT NULL DEFAULT 0 AFTER `show_in_collections`,
    ADD COLUMN `show_in_best_sellers` TINYINT(1) NOT NULL DEFAULT 0 AFTER `show_in_offers`;

-- Create testimonials table for "What our customers say" section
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
