<?php
declare(strict_types=1);

// Run this script from the command line: php database/seeds/DummyDataSeeder.php

// Define ROOT_PATH
define('ROOT_PATH', dirname(__DIR__, 2));
define('CONFIG_PATH', ROOT_PATH . '/config');
define('STORAGE_PATH', ROOT_PATH . '/storage');

// Load dependencies
require_once ROOT_PATH . '/config/bootstrap.php';

use AadeoVibes\App\Core\Database;

try {
    $db = Database::getInstance();
    
    echo "Starting Dummy Data Seed...\n";

    // 1. Clear existing data (optional, but safe for dummy data)
    $db->execute("SET FOREIGN_KEY_CHECKS = 0");
    $db->execute("TRUNCATE TABLE product_variants");
    $db->execute("TRUNCATE TABLE product_images");
    $db->execute("TRUNCATE TABLE products");
    $db->execute("TRUNCATE TABLE brands");
    $db->execute("TRUNCATE TABLE categories");
    $db->execute("SET FOREIGN_KEY_CHECKS = 1");
    echo "Cleared old products and categories.\n";

    // 2. Seed Categories
    $categories = [
        ['name' => 'Women', 'slug' => 'women', 'description' => 'Women\'s Clothing'],
        ['name' => 'Men', 'slug' => 'men', 'description' => 'Men\'s Clothing'],
        ['name' => 'Accessories', 'slug' => 'accessories', 'description' => 'Fashion Accessories']
    ];

    $catIds = [];
    foreach ($categories as $cat) {
        $db->execute("INSERT INTO categories (name, slug, description, is_active) VALUES (?, ?, ?, 1)", [$cat['name'], $cat['slug'], $cat['description']]);
        $catIds[$cat['slug']] = $db->getPdo()->lastInsertId();
    }

    // Subcategories
    $subcategories = [
        ['name' => 'Tops & Blouses', 'slug' => 'women-tops', 'parent_id' => $catIds['women']],
        ['name' => 'Dresses', 'slug' => 'women-dresses', 'parent_id' => $catIds['women']],
        ['name' => 'Shirts', 'slug' => 'men-shirts', 'parent_id' => $catIds['men']],
        ['name' => 'T-Shirts', 'slug' => 'men-tshirts', 'parent_id' => $catIds['men']]
    ];

    foreach ($subcategories as $sub) {
        $db->execute("INSERT INTO categories (name, slug, parent_id, is_active) VALUES (?, ?, ?, 1)", [$sub['name'], $sub['slug'], $sub['parent_id']]);
    }
    echo "Inserted Categories.\n";

    // 3. Seed Brands
    $db->execute("INSERT INTO brands (name, slug, is_active) VALUES ('Aadeo Exclusive', 'aadeo-exclusive', 1)");
    $brandId = $db->getPdo()->lastInsertId();

    // 4. Seed Products
    $products = [
        [
            'name' => 'Midnight Velvet Dress',
            'slug' => 'midnight-velvet-dress',
            'category_id' => $catIds['women'],
            'brand_id' => $brandId,
            'description' => 'An elegant midnight blue velvet dress perfect for evening wear. Features a sleek silhouette and comfortable fit.',
            'short_description' => 'Elegant midnight blue velvet dress.',
            'base_price' => 4999.00,
            'sale_price' => 3999.00,
            'sku' => 'AAD-W-MVD-001'
        ],
        [
            'name' => 'Classic White Linen Shirt',
            'slug' => 'classic-white-linen-shirt',
            'category_id' => $catIds['men'],
            'brand_id' => $brandId,
            'description' => 'A breathable classic white linen shirt for men. Essential for summer and casual outings.',
            'short_description' => 'Breathable classic white linen shirt.',
            'base_price' => 1999.00,
            'sale_price' => null,
            'sku' => 'AAD-M-WLS-002'
        ],
        [
            'name' => 'Ruby Red Silk Saree',
            'slug' => 'ruby-red-silk-saree',
            'category_id' => $catIds['women'],
            'brand_id' => $brandId,
            'description' => 'Premium ruby red silk saree with intricate gold zari work. Perfect for weddings and festive occasions.',
            'short_description' => 'Premium ruby red silk saree with gold zari work.',
            'base_price' => 12999.00,
            'sale_price' => 9999.00,
            'sku' => 'AAD-W-RRS-003'
        ],
        [
            'name' => 'Leather Crossbody Bag',
            'slug' => 'leather-crossbody-bag',
            'category_id' => $catIds['accessories'],
            'brand_id' => $brandId,
            'description' => 'Genuine leather crossbody bag in tan brown. Features multiple compartments and an adjustable strap.',
            'short_description' => 'Genuine leather crossbody bag in tan brown.',
            'base_price' => 2499.00,
            'sale_price' => null,
            'sku' => 'AAD-A-LCB-004'
        ]
    ];

    foreach ($products as $p) {
        $db->execute(
            "INSERT INTO products (name, slug, category_id, brand_id, description, short_description, base_price, sale_price, sku, status) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'published')",
            [$p['name'], $p['slug'], $p['category_id'], $p['brand_id'], $p['description'], $p['short_description'], $p['base_price'], $p['sale_price'], $p['sku']]
        );
        $productId = $db->getPdo()->lastInsertId();

        // Dummy image for each product (we will just use a placeholder)
        $db->execute("INSERT INTO product_images (product_id, url, is_primary) VALUES (?, ?, 1)", [$productId, '/assets/img/hero-collection.jpg']);
    }
    
    echo "Inserted Products.\n";
    echo "Seed completed successfully!\n";

} catch (Exception $e) {
    echo "Error during seed: " . $e->getMessage() . "\n";
}
