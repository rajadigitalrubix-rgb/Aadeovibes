-- =========================================================
-- Aadeo Vibes Database Migration
-- Phase 3: Collections, Current Offers, Social Settings
-- =========================================================

-- Create collections table
CREATE TABLE IF NOT EXISTS `collections` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(191) NOT NULL,
    `slug`        VARCHAR(191) NOT NULL,
    `type`        ENUM('occasional_wear','night_wear','day_wear','party_wear','ethnic_wear','kids_wear','sports_wear') NOT NULL DEFAULT 'day_wear',
    `is_active`   TINYINT(1)  NOT NULL DEFAULT 1,
    `sort_order`  INT          NOT NULL DEFAULT 0,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_collections_slug` (`slug`),
    KEY `idx_collections_active_sort` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create collection_products pivot table
CREATE TABLE IF NOT EXISTS `collection_products` (
    `collection_id` INT UNSIGNED NOT NULL,
    `product_id`    INT UNSIGNED NOT NULL,
    PRIMARY KEY (`collection_id`, `product_id`),
    KEY `idx_cp_product` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create current_offers table
CREATE TABLE IF NOT EXISTS `current_offers` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`         VARCHAR(191) NOT NULL,
    `category_id`   INT UNSIGNED             DEFAULT NULL,
    `product_id`    INT UNSIGNED             DEFAULT NULL,
    `discount_text` VARCHAR(100)  NOT NULL DEFAULT 'Up to 40% OFF',
    `image`         VARCHAR(512)             DEFAULT NULL,
    `link`          VARCHAR(512)             DEFAULT NULL,
    `sort_order`    INT           NOT NULL DEFAULT 0,
    `is_active`     TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_offers_active_sort` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add social media settings to settings table
INSERT IGNORE INTO `settings` (`key`, `value`, `group`, `label`) VALUES
('social_instagram', '', 'social', 'Instagram URL'),
('social_facebook',  '', 'social', 'Facebook URL'),
('social_pinterest', '', 'social', 'Pinterest URL'),
('social_youtube',   '', 'social', 'YouTube URL'),
('social_twitter',   '', 'social', 'Twitter/X URL'),
('site_logo',        '', 'branding', 'Site Logo URL');

-- Seed sample collections
INSERT IGNORE INTO `collections` (`id`, `name`, `slug`, `type`, `is_active`, `sort_order`) VALUES
(1, 'Occasional Wear',  'occasional-wear',  'occasional_wear', 1, 1),
(2, 'Night Wear',       'night-wear',        'night_wear',       1, 2),
(3, 'Day Wear',         'day-wear',          'day_wear',         1, 3),
(4, 'Party Wear',       'party-wear',        'party_wear',       1, 4),
(5, 'Ethnic Wear',      'ethnic-wear',       'ethnic_wear',      1, 5);

-- Seed sample current offers
INSERT IGNORE INTO `current_offers` (`id`, `title`, `discount_text`, `link`, `sort_order`, `is_active`) VALUES
(1, "Women's Ethnic — Festive Sale",  'Up to 50% OFF', '/category/women', 1, 1),
(2, "Men's Casual Collection",         'Up to 40% OFF', '/category/men',   2, 1),
(3, 'Kids Fashion Week',               'Up to 35% OFF', '/category/kids',  3, 1),
(4, 'Accessories Bonanza',             'Up to 30% OFF', '/shop',           4, 1);
