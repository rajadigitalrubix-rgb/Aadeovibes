-- ============================================================
-- Aadeo Vibes — Full Database Schema
-- Database: u406313474_aadeo
-- Version:  1.0.0 | 2026-08-27
-- Engine:   InnoDB | Charset: utf8mb4_unicode_ci
-- ============================================================
-- WARNING: Only use this with database u406313474_aadeo
-- NEVER run this against any other database
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ──────────────────────────────────────────
-- Users & Authentication
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `users` (
    `id`                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `email`              VARCHAR(255)    NOT NULL,
    `phone`              VARCHAR(20)     NULL,
    `password_hash`      VARCHAR(255)    NOT NULL,
    `first_name`         VARCHAR(100)    NOT NULL,
    `last_name`          VARCHAR(100)    NOT NULL,
    `avatar`             VARCHAR(500)    NULL,
    `role`               ENUM('customer','admin','staff') NOT NULL DEFAULT 'customer',
    `status`             ENUM('active','inactive','banned') NOT NULL DEFAULT 'active',
    `email_verified_at`  TIMESTAMP       NULL,
    `remember_token`     VARCHAR(100)    NULL,
    `created_at`         TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`         TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_email` (`email`),
    INDEX `idx_role`   (`role`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_resets` (
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `email`      VARCHAR(255) NOT NULL,
    `token`      VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_email` (`email`),
    INDEX `idx_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Roles & Permissions (RBAC)
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `roles` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`       VARCHAR(50)  NOT NULL,
    `label`      VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `permissions` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`       VARCHAR(100) NOT NULL,
    `label`      VARCHAR(200) NOT NULL,
    `module`     VARCHAR(50)  NOT NULL,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `role_permissions` (
    `role_id`       INT UNSIGNED NOT NULL,
    `permission_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`role_id`, `permission_id`),
    FOREIGN KEY (`role_id`)       REFERENCES `roles`(`id`)       ON DELETE CASCADE,
    FOREIGN KEY (`permission_id`) REFERENCES `permissions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `staff` (
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    BIGINT UNSIGNED NOT NULL,
    `role_id`    INT UNSIGNED    NOT NULL,
    `notes`      TEXT            NULL,
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_user` (`user_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Catalog: Categories & Brands
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `categories` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `parent_id`       INT UNSIGNED    NULL,
    `name`            VARCHAR(100)    NOT NULL,
    `slug`            VARCHAR(120)    NOT NULL,
    `description`     TEXT            NULL,
    `image`           VARCHAR(500)    NULL,
    `sort_order`      INT             NOT NULL DEFAULT 0,
    `is_active`       TINYINT(1)      NOT NULL DEFAULT 1,
    `seo_title`       VARCHAR(255)    NULL,
    `seo_description` VARCHAR(500)    NULL,
    `created_at`      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_slug` (`slug`),
    INDEX `idx_parent` (`parent_id`),
    INDEX `idx_active` (`is_active`),
    FOREIGN KEY (`parent_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `brands` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(100) NOT NULL,
    `slug`        VARCHAR(120) NOT NULL,
    `logo`        VARCHAR(500) NULL,
    `description` TEXT         NULL,
    `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_name` (`name`),
    UNIQUE KEY `uk_slug` (`slug`),
    INDEX `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Products
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `products` (
    `id`                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category_id`       INT UNSIGNED    NOT NULL,
    `brand_id`          INT UNSIGNED    NULL,
    `name`              VARCHAR(300)    NOT NULL,
    `slug`              VARCHAR(320)    NOT NULL,
    `sku`               VARCHAR(100)    NULL,
    `short_description` TEXT            NULL,
    `description`       LONGTEXT        NULL,
    `material`          VARCHAR(200)    NULL,
    `care_instructions` TEXT            NULL,
    `weight`            DECIMAL(8,2)    NULL,
    `base_price`        DECIMAL(12,2)   NOT NULL,
    `sale_price`        DECIMAL(12,2)   NULL,
    `cost_price`        DECIMAL(12,2)   NULL,
    `tax_rate`          DECIMAL(5,2)    NOT NULL DEFAULT 0.00,
    `is_featured`       TINYINT(1)      NOT NULL DEFAULT 0,
    `is_new_arrival`    TINYINT(1)      NOT NULL DEFAULT 0,
    `is_best_seller`    TINYINT(1)      NOT NULL DEFAULT 0,
    `badge`             VARCHAR(50)     NULL,
    `status`            ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
    `seo_title`         VARCHAR(255)    NULL,
    `seo_description`   VARCHAR(500)    NULL,
    `sort_order`        INT             NOT NULL DEFAULT 0,
    `total_sold`        INT UNSIGNED    NOT NULL DEFAULT 0,
    `average_rating`    DECIMAL(3,2)    NOT NULL DEFAULT 0.00,
    `review_count`      INT UNSIGNED    NOT NULL DEFAULT 0,
    `created_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_slug` (`slug`),
    UNIQUE KEY `uk_sku`  (`sku`),
    INDEX `idx_category`    (`category_id`),
    INDEX `idx_brand`       (`brand_id`),
    INDEX `idx_status`      (`status`),
    INDEX `idx_featured`    (`is_featured`),
    INDEX `idx_new_arrival` (`is_new_arrival`),
    INDEX `idx_best_seller` (`is_best_seller`),
    FULLTEXT `idx_search`   (`name`, `short_description`),
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`brand_id`)    REFERENCES `brands`(`id`)     ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `product_images` (
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `url`        VARCHAR(500)    NOT NULL,
    `alt_text`   VARCHAR(300)    NULL,
    `sort_order` INT             NOT NULL DEFAULT 0,
    `is_primary` TINYINT(1)      NOT NULL DEFAULT 0,
    `color`      VARCHAR(50)     NULL,
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_product` (`product_id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `product_variants` (
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `sku`        VARCHAR(100)    NOT NULL,
    `color`      VARCHAR(50)     NULL,
    `color_code` VARCHAR(10)     NULL,
    `size`       VARCHAR(20)     NULL,
    `price`      DECIMAL(12,2)   NULL,
    `sale_price` DECIMAL(12,2)   NULL,
    `weight`     DECIMAL(8,2)    NULL,
    `image_url`  VARCHAR(500)    NULL,
    `is_active`  TINYINT(1)      NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_sku` (`sku`),
    UNIQUE KEY `uk_variant` (`product_id`, `color`, `size`),
    INDEX `idx_product` (`product_id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Inventory
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `inventory` (
    `id`                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `variant_id`         BIGINT UNSIGNED NOT NULL,
    `quantity_available` INT             NOT NULL DEFAULT 0,
    `quantity_reserved`  INT             NOT NULL DEFAULT 0,
    `low_stock_threshold` INT            NOT NULL DEFAULT 5,
    `allow_backorder`    TINYINT(1)      NOT NULL DEFAULT 0,
    `updated_at`         TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_variant` (`variant_id`),
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inventory_transactions` (
    `id`             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `variant_id`     BIGINT UNSIGNED NOT NULL,
    `user_id`        BIGINT UNSIGNED NULL,
    `type`           ENUM('stock_in','stock_out','adjustment','reserved','released','returned') NOT NULL,
    `quantity`       INT             NOT NULL,
    `reason`         VARCHAR(300)    NULL,
    `reference_id`   BIGINT UNSIGNED NULL,
    `reference_type` VARCHAR(50)     NULL,
    `created_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_variant` (`variant_id`),
    INDEX `idx_type`    (`type`),
    INDEX `idx_created` (`created_at`),
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Addresses
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `addresses` (
    `id`            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`       BIGINT UNSIGNED NOT NULL,
    `label`         VARCHAR(50)     NULL,
    `first_name`    VARCHAR(100)    NOT NULL,
    `last_name`     VARCHAR(100)    NOT NULL,
    `phone`         VARCHAR(20)     NOT NULL,
    `address_line1` VARCHAR(300)    NOT NULL,
    `address_line2` VARCHAR(300)    NULL,
    `city`          VARCHAR(100)    NOT NULL,
    `state`         VARCHAR(100)    NOT NULL,
    `pincode`       VARCHAR(20)     NOT NULL,
    `country`       VARCHAR(100)    NOT NULL DEFAULT 'India',
    `is_default`    TINYINT(1)      NOT NULL DEFAULT 0,
    `created_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_user` (`user_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Cart
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `carts` (
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    BIGINT UNSIGNED NULL,
    `session_id` VARCHAR(128)    NULL,
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_user`    (`user_id`),
    INDEX `idx_session` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cart_items` (
    `id`             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `cart_id`        BIGINT UNSIGNED NOT NULL,
    `variant_id`     BIGINT UNSIGNED NOT NULL,
    `quantity`       INT UNSIGNED    NOT NULL DEFAULT 1,
    `price_snapshot` DECIMAL(12,2)   NOT NULL,
    `created_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_cart_variant` (`cart_id`, `variant_id`),
    FOREIGN KEY (`cart_id`)    REFERENCES `carts`(`id`)            ON DELETE CASCADE,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Wishlist
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `wishlists` (
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_user` (`user_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `wishlist_items` (
    `id`          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `wishlist_id` BIGINT UNSIGNED NOT NULL,
    `product_id`  BIGINT UNSIGNED NOT NULL,
    `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_wishlist_product` (`wishlist_id`, `product_id`),
    FOREIGN KEY (`wishlist_id`) REFERENCES `wishlists`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`)  REFERENCES `products`(`id`)  ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Coupons
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `coupons` (
    `id`               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `code`             VARCHAR(50)     NOT NULL,
    `type`             ENUM('percentage','fixed') NOT NULL,
    `value`            DECIMAL(12,2)   NOT NULL,
    `minimum_order`    DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    `maximum_discount` DECIMAL(12,2)   NULL,
    `usage_limit`      INT UNSIGNED    NULL,
    `per_user_limit`   INT UNSIGNED    NOT NULL DEFAULT 1,
    `used_count`       INT UNSIGNED    NOT NULL DEFAULT 0,
    `is_first_order`   TINYINT(1)      NOT NULL DEFAULT 0,
    `applicable_to`    ENUM('all','product','category') NOT NULL DEFAULT 'all',
    `applicable_id`    BIGINT UNSIGNED NULL,
    `is_active`        TINYINT(1)      NOT NULL DEFAULT 1,
    `starts_at`        TIMESTAMP       NULL,
    `expires_at`       TIMESTAMP       NULL,
    `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_code`  (`code`),
    INDEX `idx_active`    (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `coupon_usages` (
    `id`        BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `coupon_id` BIGINT UNSIGNED NOT NULL,
    `user_id`   BIGINT UNSIGNED NOT NULL,
    `order_id`  BIGINT UNSIGNED NOT NULL,
    `used_at`   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_coupon` (`coupon_id`),
    INDEX `idx_user`   (`user_id`),
    FOREIGN KEY (`coupon_id`) REFERENCES `coupons`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`)   REFERENCES `users`(`id`)   ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Orders
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `orders` (
    `id`             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_number`   VARCHAR(30)     NOT NULL,
    `user_id`        BIGINT UNSIGNED NULL,
    `guest_email`    VARCHAR(255)    NULL,
    `status`         ENUM('pending','confirmed','processing','packed','shipped','delivered','cancelled','returned','refunded','exchange_requested','exchange_completed','failed') NOT NULL DEFAULT 'pending',
    `subtotal`       DECIMAL(12,2)   NOT NULL,
    `discount_amount` DECIMAL(12,2)  NOT NULL DEFAULT 0.00,
    `coupon_id`      BIGINT UNSIGNED NULL,
    `coupon_code`    VARCHAR(50)     NULL,
    `shipping_charge` DECIMAL(12,2)  NOT NULL DEFAULT 0.00,
    `tax_amount`     DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    `grand_total`    DECIMAL(12,2)   NOT NULL,
    `payment_method` VARCHAR(50)     NOT NULL DEFAULT 'cod',
    `payment_status` ENUM('pending','paid','failed','refunded','partially_refunded') NOT NULL DEFAULT 'pending',
    `notes`          TEXT            NULL,
    `created_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_order_number` (`order_number`),
    INDEX `idx_user`    (`user_id`),
    INDEX `idx_status`  (`status`),
    INDEX `idx_payment` (`payment_status`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_items` (
    `id`           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id`     BIGINT UNSIGNED NOT NULL,
    `product_id`   BIGINT UNSIGNED NOT NULL,
    `variant_id`   BIGINT UNSIGNED NOT NULL,
    `product_name` VARCHAR(300)    NOT NULL,
    `color`        VARCHAR(50)     NULL,
    `size`         VARCHAR(20)     NULL,
    `sku`          VARCHAR(100)    NULL,
    `quantity`     INT UNSIGNED    NOT NULL,
    `unit_price`   DECIMAL(12,2)   NOT NULL,
    `discount`     DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    `total`        DECIMAL(12,2)   NOT NULL,
    INDEX `idx_order` (`order_id`),
    FOREIGN KEY (`order_id`)   REFERENCES `orders`(`id`)           ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)         ON DELETE RESTRICT,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_addresses` (
    `id`            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id`      BIGINT UNSIGNED NOT NULL,
    `type`          ENUM('shipping','billing') NOT NULL DEFAULT 'shipping',
    `first_name`    VARCHAR(100)    NOT NULL,
    `last_name`     VARCHAR(100)    NOT NULL,
    `phone`         VARCHAR(20)     NOT NULL,
    `address_line1` VARCHAR(300)    NOT NULL,
    `address_line2` VARCHAR(300)    NULL,
    `city`          VARCHAR(100)    NOT NULL,
    `state`         VARCHAR(100)    NOT NULL,
    `pincode`       VARCHAR(20)     NOT NULL,
    `country`       VARCHAR(100)    NOT NULL DEFAULT 'India',
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_status_history` (
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id`   BIGINT UNSIGNED NOT NULL,
    `status`     VARCHAR(50)     NOT NULL,
    `note`       TEXT            NULL,
    `created_by` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_order` (`order_id`),
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payments` (
    `id`                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id`           BIGINT UNSIGNED NOT NULL,
    `gateway`            VARCHAR(50)     NOT NULL,
    `gateway_order_id`   VARCHAR(200)    NULL,
    `gateway_payment_id` VARCHAR(200)    NULL,
    `amount`             DECIMAL(12,2)   NOT NULL,
    `currency`           VARCHAR(10)     NOT NULL DEFAULT 'INR',
    `status`             ENUM('pending','success','failed','refunded') NOT NULL DEFAULT 'pending',
    `raw_response`       JSON            NULL,
    `created_at`         TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`         TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_order` (`order_id`),
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Reviews
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `reviews` (
    `id`            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id`    BIGINT UNSIGNED NOT NULL,
    `user_id`       BIGINT UNSIGNED NOT NULL,
    `order_item_id` BIGINT UNSIGNED NULL,
    `rating`        TINYINT UNSIGNED NOT NULL,
    `title`         VARCHAR(200)    NULL,
    `body`          TEXT            NULL,
    `is_verified`   TINYINT(1)      NOT NULL DEFAULT 0,
    `status`        ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    `is_reported`   TINYINT(1)      NOT NULL DEFAULT 0,
    `created_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_user_product` (`user_id`, `product_id`),
    INDEX `idx_product` (`product_id`),
    INDEX `idx_status`  (`status`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`)    REFERENCES `users`(`id`)    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `review_images` (
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `review_id`  BIGINT UNSIGNED NOT NULL,
    `url`        VARCHAR(500)    NOT NULL,
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`review_id`) REFERENCES `reviews`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Returns & Exchanges
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `returns` (
    `id`            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id`      BIGINT UNSIGNED NOT NULL,
    `user_id`       BIGINT UNSIGNED NOT NULL,
    `type`          ENUM('return','exchange') NOT NULL,
    `reason`        VARCHAR(300)    NOT NULL,
    `description`   TEXT            NULL,
    `status`        ENUM('requested','approved','rejected','processing','completed','refund_initiated','refunded') NOT NULL DEFAULT 'requested',
    `admin_notes`   TEXT            NULL,
    `refund_amount` DECIMAL(12,2)   NULL,
    `created_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_order`  (`order_id`),
    INDEX `idx_user`   (`user_id`),
    INDEX `idx_status` (`status`),
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`user_id`)  REFERENCES `users`(`id`)  ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `return_items` (
    `id`             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `return_id`      BIGINT UNSIGNED NOT NULL,
    `order_item_id`  BIGINT UNSIGNED NOT NULL,
    `quantity`       INT UNSIGNED    NOT NULL,
    `reason`         VARCHAR(300)    NULL,
    `evidence_image` VARCHAR(500)    NULL,
    FOREIGN KEY (`return_id`)     REFERENCES `returns`(`id`)     ON DELETE CASCADE,
    FOREIGN KEY (`order_item_id`) REFERENCES `order_items`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Shipping
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `shipping_methods` (
    `id`                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`               VARCHAR(100)    NOT NULL,
    `description`        VARCHAR(300)    NULL,
    `charge`             DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    `free_above`         DECIMAL(12,2)   NULL,
    `estimated_days_min` INT             NULL,
    `estimated_days_max` INT             NULL,
    `is_active`          TINYINT(1)      NOT NULL DEFAULT 1,
    `sort_order`         INT             NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `shipments` (
    `id`             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id`       BIGINT UNSIGNED NOT NULL,
    `method_id`      INT UNSIGNED    NULL,
    `tracking_number` VARCHAR(200)   NULL,
    `courier`        VARCHAR(100)    NULL,
    `tracking_url`   VARCHAR(500)    NULL,
    `shipped_at`     TIMESTAMP       NULL,
    `delivered_at`   TIMESTAMP       NULL,
    `created_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_order` (`order_id`),
    FOREIGN KEY (`order_id`)  REFERENCES `orders`(`id`)           ON DELETE CASCADE,
    FOREIGN KEY (`method_id`) REFERENCES `shipping_methods`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Notifications
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `notifications` (
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    BIGINT UNSIGNED NOT NULL,
    `type`       VARCHAR(100)    NOT NULL,
    `title`      VARCHAR(300)    NOT NULL,
    `message`    TEXT            NOT NULL,
    `data`       JSON            NULL,
    `is_read`    TINYINT(1)      NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_user`    (`user_id`),
    INDEX `idx_is_read` (`is_read`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Audit Logs
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id`          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`     BIGINT UNSIGNED NULL,
    `action`      VARCHAR(100)    NOT NULL,
    `entity_type` VARCHAR(50)     NULL,
    `entity_id`   BIGINT UNSIGNED NULL,
    `old_value`   JSON            NULL,
    `new_value`   JSON            NULL,
    `ip_address`  VARCHAR(45)     NULL,
    `user_agent`  VARCHAR(500)    NULL,
    `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_user`    (`user_id`),
    INDEX `idx_action`  (`action`),
    INDEX `idx_entity`  (`entity_type`, `entity_id`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Settings
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `settings` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key`        VARCHAR(100)  NOT NULL,
    `value`      LONGTEXT      NULL,
    `type`       VARCHAR(20)   NOT NULL DEFAULT 'string',
    `group`      VARCHAR(50)   NOT NULL DEFAULT 'general',
    `updated_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────
-- Media
-- ──────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `media` (
    `id`          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `filename`    VARCHAR(300)    NOT NULL,
    `original`    VARCHAR(300)    NOT NULL,
    `mime_type`   VARCHAR(100)    NOT NULL,
    `size`        INT UNSIGNED    NOT NULL,
    `path`        VARCHAR(500)    NOT NULL,
    `url`         VARCHAR(500)    NOT NULL,
    `uploaded_by` BIGINT UNSIGNED NULL,
    `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`uploaded_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ──────────────────────────────────────────
-- Seed: Default Data
-- ──────────────────────────────────────────

-- Default Roles
INSERT IGNORE INTO `roles` (`name`, `label`) VALUES
('super_admin',      'Super Administrator'),
('admin',            'Administrator'),
('product_manager',  'Product Manager'),
('order_manager',    'Order Manager'),
('inventory_manager','Inventory Manager'),
('marketing_manager','Marketing Manager'),
('customer_support', 'Customer Support'),
('accountant',       'Accountant');

-- Default Shipping Methods
INSERT IGNORE INTO `shipping_methods` (`name`, `description`, `charge`, `free_above`, `estimated_days_min`, `estimated_days_max`, `is_active`, `sort_order`) VALUES
('Standard Delivery', 'Delivered in 5-7 business days', 99.00, 999.00, 5, 7, 1, 1),
('Express Delivery',  'Delivered in 2-3 business days', 199.00, NULL, 2, 3, 1, 2),
('Cash on Delivery',  'Pay when your order arrives',    0.00, NULL, 5, 7, 1, 3);

-- Default Settings
INSERT IGNORE INTO `settings` (`key`, `value`, `type`, `group`) VALUES
('store_name',        'Aadeo Vibes',                        'string',  'general'),
('store_email',       'info@aadeo.digitalrubix.site',       'string',  'general'),
('store_phone',       '',                                    'string',  'general'),
('currency_code',     'INR',                                 'string',  'general'),
('currency_symbol',   '₹',                                   'string',  'general'),
('tax_rate',          '18',                                   'integer', 'tax'),
('cod_enabled',       '1',                                   'boolean', 'payment'),
('online_payment_enabled', '0',                              'boolean', 'payment'),
('free_shipping_above', '999',                               'integer', 'shipping'),
('maintenance_mode',  '0',                                   'boolean', 'general'),
('announcement_text', 'Free shipping on orders above ₹999 | Use code WELCOME10 for 10% off', 'string', 'general');

CREATE TABLE IF NOT EXISTS addresses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address_line1 VARCHAR(255) NOT NULL,
    address_line2 VARCHAR(255),
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL DEFAULT 'India',
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

