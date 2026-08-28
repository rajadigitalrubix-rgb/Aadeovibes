<?php
declare(strict_types=1);
ini_set('display_errors', '1');
error_reporting(E_ALL);

$pdo = new PDO('mysql:host=localhost;dbname=u406313474_aadeo;charset=utf8mb4', 'u406313474_aadeo', 'Aadeovibes1122334455', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);

// 1. Seed Categories
$categories = [
    [1, 'Women', 'women', 'Womens Fashion', NULL],
    [2, 'Men', 'men', 'Mens Fashion', NULL],
    [3, 'Kids', 'kids', 'Kids Fashion', NULL],
    [4, 'Kurtis', 'kurtis', 'Beautiful Ethnic Kurtis', 1],
    [5, 'Sarees', 'sarees', 'Elegant Sarees', 1],
    [6, 'Shirts', 'shirts', 'Casual & Formal Shirts', 2]
];
$stmt = $pdo->prepare("INSERT IGNORE INTO categories (id, name, slug, description, parent_id) VALUES (?, ?, ?, ?, ?)");
foreach ($categories as $c) $stmt->execute($c);
echo "Categories seeded.\n";

// 2. Seed Brands
$brands = [
    [1, 'Aadeo Exclusives', 'aadeo-exclusives'],
    [2, 'Vibes Premium', 'vibes-premium']
];
$stmt = $pdo->prepare("INSERT IGNORE INTO brands (id, name, slug) VALUES (?, ?, ?)");
foreach ($brands as $b) $stmt->execute($b);
echo "Brands seeded.\n";

// 3. Seed Products
$products = [
    [
        'name' => 'Emerald Green Embroidered Anarkali Suit',
        'slug' => 'emerald-green-embroidered-anarkali',
        'sku' => 'AAD-AN-001',
        'description' => 'Stunning emerald green Anarkali suit with intricate gold zardozi embroidery. Perfect for festive occasions and weddings. Includes matching dupatta and leggings.',
        'base_price' => 4999.00,
        'sale_price' => 3999.00,
        'category_id' => 4, // Kurtis
        'brand_id' => 1,
        'status' => 'active'
    ],
    [
        'name' => 'Royal Blue Silk Saree with Zari Work',
        'slug' => 'royal-blue-silk-saree-zari',
        'sku' => 'AAD-SR-002',
        'description' => 'Luxurious royal blue silk saree featuring traditional gold zari borders. Comes with an unstitched blouse piece. Ideal for parties and cultural events.',
        'base_price' => 7999.00,
        'sale_price' => 6499.00,
        'category_id' => 5, // Sarees
        'brand_id' => 2,
        'status' => 'active'
    ],
    [
        'name' => 'Men\'s Classic White Linen Kurta',
        'slug' => 'mens-classic-white-linen-kurta',
        'sku' => 'AAD-MK-003',
        'description' => 'Breathable and stylish 100% linen white kurta for men. Features a mandarin collar and coconut shell buttons. Perfect for summer festivities.',
        'base_price' => 1999.00,
        'sale_price' => NULL,
        'category_id' => 2, // Men
        'brand_id' => 1,
        'status' => 'active'
    ]
];

$stmtProduct = $pdo->prepare("INSERT IGNORE INTO products (name, slug, sku, description, base_price, sale_price, category_id, brand_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
foreach ($products as $p) {
    $stmtProduct->execute([
        $p['name'], $p['slug'], $p['sku'], $p['description'], $p['base_price'], $p['sale_price'], $p['category_id'], $p['brand_id'], $p['status']
    ]);
}
echo "Products seeded.\n";

echo "Demo Data Entry Complete!\n";
