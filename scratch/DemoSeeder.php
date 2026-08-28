<?php
declare(strict_types=1);
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Run this script from the command line: php scratch/DemoSeeder.php
define('ROOT_PATH', __DIR__ . '/public_html');
define('APP_PATH',     ROOT_PATH . '/app');
define('CONFIG_PATH',  ROOT_PATH . '/config');
define('VIEWS_PATH',   ROOT_PATH . '/views');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('PUBLIC_PATH',  ROOT_PATH . '/public');

require_once CONFIG_PATH . '/bootstrap.php';

use AadeoVibes\App\Core\Database;

try {
    $db = Database::getInstance();
    
    echo "Starting Additional Demo Data Seed...\n";

    // 1. Seed Demo Customers
    echo "Seeding Customers...\n";
    $customers = [
        ['first_name' => 'John', 'last_name' => 'Doe', 'email' => 'john.doe@example.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'role' => 'customer', 'status' => 'active'],
        ['first_name' => 'Jane', 'last_name' => 'Smith', 'email' => 'jane.smith@example.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'role' => 'customer', 'status' => 'active'],
        ['first_name' => 'Rahul', 'last_name' => 'Sharma', 'email' => 'rahul.s@example.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'role' => 'customer', 'status' => 'active']
    ];

    $customerIds = [];
    foreach ($customers as $c) {
        // check if exists
        $exists = $db->fetchOne("SELECT id FROM users WHERE email = ?", [$c['email']]);
        if (!$exists) {
            $db->insert(
                "INSERT INTO users (first_name, last_name, email, password_hash, role, status) VALUES (?, ?, ?, ?, ?, ?)",
                [$c['first_name'], $c['last_name'], $c['email'], $c['password'], $c['role'], $c['status']]
            );
            $customerIds[] = $db->getPdo()->lastInsertId();
        } else {
            $customerIds[] = $exists['id'];
        }
    }

    // 2. Seed Demo Orders
    echo "Seeding Orders...\n";
    $orders = [
        [
            'user_id' => $customerIds[0],
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'status' => 'delivered',
            'payment_status' => 'paid',
            'payment_method' => 'card',
            'total_amount' => 4999.00,
            'subtotal' => 4999.00,
            'shipping_charge' => 0.00
        ],
        [
            'user_id' => $customerIds[1],
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => 'cod',
            'total_amount' => 1999.00,
            'subtotal' => 1899.00,
            'shipping_charge' => 100.00
        ],
        [
            'user_id' => $customerIds[2],
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'status' => 'processing',
            'payment_status' => 'paid',
            'payment_method' => 'upi',
            'total_amount' => 9999.00,
            'subtotal' => 9999.00,
            'shipping_charge' => 0.00
        ]
    ];

    $orderIds = [];
    foreach ($orders as $o) {
        $db->insert(
            "INSERT INTO orders (user_id, order_number, status, payment_status, payment_method, total_amount, subtotal, shipping_charge) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [$o['user_id'], $o['order_number'], $o['status'], $o['payment_status'], $o['payment_method'], $o['total_amount'], $o['subtotal'], $o['shipping_charge']]
        );
        $orderIds[] = $db->getPdo()->lastInsertId();
    }

    // 3. Seed Coupons
    echo "Seeding Coupons...\n";
    $coupons = [
        ['code' => 'WELCOME10', 'type' => 'percentage', 'value' => 10.00, 'minimum_order' => 1000.00, 'usage_limit' => 100, 'starts_at' => date('Y-m-d H:i:s'), 'expires_at' => date('Y-m-d H:i:s', strtotime('+30 days')), 'is_active' => 1],
        ['code' => 'FESTIVE500', 'type' => 'fixed', 'value' => 500.00, 'minimum_order' => 3000.00, 'usage_limit' => 50, 'starts_at' => date('Y-m-d H:i:s'), 'expires_at' => date('Y-m-d H:i:s', strtotime('+15 days')), 'is_active' => 1]
    ];

    foreach ($coupons as $c) {
        $exists = $db->fetchOne("SELECT id FROM coupons WHERE code = ?", [$c['code']]);
        if (!$exists) {
            $db->insert(
                "INSERT INTO coupons (code, type, value, minimum_order, usage_limit, starts_at, expires_at, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                [$c['code'], $c['type'], $c['value'], $c['minimum_order'], $c['usage_limit'], $c['starts_at'], $c['expires_at'], $c['is_active']]
            );
        }
    }

    // 4. Seed Reviews (Needs product IDs)
    echo "Seeding Reviews...\n";
    $products = $db->fetchAll("SELECT id FROM products LIMIT 3");
    if (count($products) > 0) {
        $reviews = [
            ['product_id' => $products[0]['id'], 'user_id' => $customerIds[0], 'rating' => 5, 'title' => 'Great product', 'body' => 'Excellent quality and perfect fit! Highly recommended.', 'status' => 'approved'],
            ['product_id' => $products[0]['id'] ?? $products[0]['id'], 'user_id' => $customerIds[1], 'rating' => 4, 'title' => 'Good', 'body' => 'Very good, but delivery took a bit longer.', 'status' => 'approved'],
            ['product_id' => $products[1]['id'] ?? $products[0]['id'], 'user_id' => $customerIds[2], 'rating' => 5, 'title' => 'Love it', 'body' => 'Absolutely love it!', 'status' => 'pending']
        ];

        foreach ($reviews as $r) {
            $db->insert(
                "INSERT INTO reviews (product_id, user_id, rating, title, body, status) VALUES (?, ?, ?, ?, ?, ?)",
                [$r['product_id'], $r['user_id'], $r['rating'], $r['title'], $r['body'], $r['status']]
            );
        }
    }

    echo "Seed completed successfully!\n";

} catch (Throwable $e) { // Changed Exception to Throwable to catch Errors too
    http_response_code(500);
    echo "Error during seed: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
