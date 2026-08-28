<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Core\BaseController;

/**
 * ShopController
 * Handles public-facing product catalog, categories, search, and product details.
 */
class ShopController extends BaseController
{
    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 16;
        $offset = ($page - 1) * $limit;

        // Fetch products
        $products = $this->db->fetchAll(
            "SELECT p.*, 
             (SELECT c.name FROM categories c JOIN category_product cp ON cp.category_id = c.id WHERE cp.product_id = p.id LIMIT 1) as category_name, 
             b.name as brand_name 
             FROM products p
             LEFT JOIN brands b ON p.brand_id = b.id
             WHERE p.status = 'published'
             ORDER BY p.created_at DESC
             LIMIT $limit OFFSET $offset"
        );

        $totalProducts = $this->db->fetchOne("SELECT COUNT(id) as cnt FROM products WHERE status = 'published'")['cnt'] ?? 0;
        $totalPages = ceil($totalProducts / $limit);

        // Fetch categories for sidebar filter
        $categories = $this->db->fetchAll("SELECT * FROM categories WHERE is_active = 1 AND parent_id IS NULL ORDER BY name");

        $pageTitle = 'Shop All Products';
        $this->render('customer/shop/index', compact('pageTitle', 'products', 'categories', 'page', 'totalPages'));
    }

    public function category(string $slug): void
    {
        $category = $this->db->fetchOne("SELECT * FROM categories WHERE slug = ? AND is_active = 1", [$slug]);
        if (!$category) {
            $this->redirect('/404');
        }

        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 16;
        $offset = ($page - 1) * $limit;

        $products = $this->db->fetchAll(
            "SELECT p.*, 
             (SELECT cat.name FROM categories cat JOIN category_product catp ON catp.category_id = cat.id WHERE catp.product_id = p.id LIMIT 1) as category_name, 
             b.name as brand_name 
             FROM products p
             LEFT JOIN brands b ON p.brand_id = b.id
             WHERE p.status = 'published' AND EXISTS (SELECT 1 FROM category_product cp WHERE cp.product_id = p.id AND (cp.category_id = ? OR cp.category_id IN (SELECT id FROM categories WHERE parent_id = ?)))
             ORDER BY p.created_at DESC
             LIMIT $limit OFFSET $offset",
            [$category['id'], $category['id']]
        );

        $totalProducts = $this->db->fetchOne(
            "SELECT COUNT(p.id) as cnt 
             FROM products p
             WHERE p.status = 'published' AND EXISTS (SELECT 1 FROM category_product cp WHERE cp.product_id = p.id AND (cp.category_id = ? OR cp.category_id IN (SELECT id FROM categories WHERE parent_id = ?)))",
            [$category['id'], $category['id']]
        )['cnt'] ?? 0;
        $totalPages = ceil($totalProducts / $limit);

        $categories = $this->db->fetchAll("SELECT * FROM categories WHERE is_active = 1 AND parent_id IS NULL ORDER BY name");

        $pageTitle = $category['name'];
        $this->render('customer/shop/index', compact('pageTitle', 'products', 'categories', 'page', 'totalPages', 'category'));
    }

    public function collection(string $slug): void
    {
        // For collection, there is no slug column in collections table. We have type or id?
        // Wait, did we add a slug to collections? Let's check DB schema.
        // I will use type as slug since type is string like 'day_wear'.
        $collection = $this->db->fetchOne("SELECT * FROM collections WHERE slug = ? AND is_active = 1", [$slug]);
        if (!$collection) {
            $this->redirect('/404');
        }

        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 16;
        $offset = ($page - 1) * $limit;

        $products = $this->db->fetchAll(
            "SELECT p.*, 
             (SELECT cat.name FROM categories cat JOIN category_product cp2 ON cp2.category_id = cat.id WHERE cp2.product_id = p.id LIMIT 1) as category_name, 
             b.name as brand_name 
             FROM products p
             JOIN collection_products cp ON p.id = cp.product_id
             LEFT JOIN brands b ON p.brand_id = b.id
             WHERE p.status = 'published' AND cp.collection_id = ?
             ORDER BY p.created_at DESC
             LIMIT $limit OFFSET $offset",
            [$collection['id']]
        );

        $totalProducts = $this->db->fetchOne(
            "SELECT COUNT(p.id) as cnt 
             FROM products p
             JOIN collection_products cp ON p.id = cp.product_id
             WHERE p.status = 'published' AND cp.collection_id = ?", 
            [$collection['id']]
        )['cnt'] ?? 0;
        $totalPages = ceil($totalProducts / $limit);

        $categories = $this->db->fetchAll("SELECT * FROM categories WHERE is_active = 1 AND parent_id IS NULL ORDER BY name");

        $pageTitle = $collection['name'];
        $this->render('customer/shop/index', compact('pageTitle', 'products', 'categories', 'page', 'totalPages', 'collection'));
    }

    public function offer(string $id): void
    {
        $offer = $this->db->fetchOne("SELECT * FROM current_offers WHERE id = ? AND is_active = 1", [$id]);
        if (!$offer) {
            $this->redirect('/404');
        }

        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 16;
        $offset = ($page - 1) * $limit;

        $products = $this->db->fetchAll(
            "SELECT p.*, 
             (SELECT cat.name FROM categories cat JOIN category_product cp2 ON cp2.category_id = cat.id WHERE cp2.product_id = p.id LIMIT 1) as category_name, 
             b.name as brand_name 
             FROM products p
             JOIN current_offer_products cop ON p.id = cop.product_id
             LEFT JOIN brands b ON p.brand_id = b.id
             WHERE p.status = 'published' AND cop.offer_id = ?
             ORDER BY p.created_at DESC
             LIMIT $limit OFFSET $offset",
            [$offer['id']]
        );

        $totalProducts = $this->db->fetchOne(
            "SELECT COUNT(p.id) as cnt 
             FROM products p
             JOIN current_offer_products cop ON p.id = cop.product_id
             WHERE p.status = 'published' AND cop.offer_id = ?", 
            [$offer['id']]
        )['cnt'] ?? 0;
        $totalPages = ceil($totalProducts / $limit);

        $categories = $this->db->fetchAll("SELECT * FROM categories WHERE is_active = 1 AND parent_id IS NULL ORDER BY name");

        $pageTitle = $offer['title'];
        $this->render('customer/shop/index', compact('pageTitle', 'products', 'categories', 'page', 'totalPages', 'offer'));
    }

    public function newArrivals(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 16;
        $offset = ($page - 1) * $limit;

        $products = $this->db->fetchAll(
            "SELECT p.*, 
             (SELECT cat.name FROM categories cat JOIN category_product cp ON cp.category_id = cat.id WHERE cp.product_id = p.id LIMIT 1) as category_name, 
             b.name as brand_name 
             FROM products p
             LEFT JOIN brands b ON p.brand_id = b.id
             WHERE p.status = 'published' AND p.is_new_arrival = 1
             ORDER BY p.created_at DESC
             LIMIT $limit OFFSET $offset"
        );

        $total = $this->db->fetchOne(
            "SELECT COUNT(p.id) as count 
             FROM products p
             WHERE p.status = 'published' AND p.is_new_arrival = 1"
        )['count'] ?? 0;
        
        $totalPages = ceil($total / $limit);
        $pageTitle = 'New Arrivals';
        
        $categories = $this->db->fetchAll("SELECT id, name, slug FROM categories WHERE is_active = 1 ORDER BY name ASC");
        
        $this->render('customer/shop/index', compact('pageTitle', 'products', 'categories', 'page', 'totalPages'));
    }


    public function search(): void
    {
        $query = trim($_GET['q'] ?? '');
        
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 16;
        $offset = ($page - 1) * $limit;

        if ($query) {
            $likeQuery = '%' . $query . '%';
            $products = $this->db->fetchAll(
                "SELECT p.*, 
                 (SELECT c.name FROM categories c JOIN category_product cp ON cp.category_id = c.id WHERE cp.product_id = p.id LIMIT 1) as category_name, 
                 b.name as brand_name 
                 FROM products p
                 LEFT JOIN brands b ON p.brand_id = b.id
                 WHERE p.status = 'published' AND (p.name LIKE ? OR p.description LIKE ? OR p.sku LIKE ?)
                 ORDER BY p.created_at DESC
                 LIMIT $limit OFFSET $offset",
                [$likeQuery, $likeQuery, $likeQuery]
            );
            $totalProducts = $this->db->fetchOne(
                "SELECT COUNT(id) as cnt FROM products WHERE status = 'published' AND (name LIKE ? OR description LIKE ? OR sku LIKE ?)", 
                [$likeQuery, $likeQuery, $likeQuery]
            )['cnt'] ?? 0;
        } else {
            $products = [];
            $totalProducts = 0;
        }

        $totalPages = ceil($totalProducts / $limit);
        $categories = $this->db->fetchAll("SELECT * FROM categories WHERE is_active = 1 AND parent_id IS NULL ORDER BY name");

        $pageTitle = 'Search Results for "' . htmlspecialchars($query) . '"';
        $this->render('customer/shop/index', compact('pageTitle', 'products', 'categories', 'page', 'totalPages', 'query'));
    }

    public function show(string $slug): void
    {
        $product = $this->db->fetchOne(
            "SELECT p.*, 
             (SELECT c.name FROM categories c JOIN category_product cp ON cp.category_id = c.id WHERE cp.product_id = p.id LIMIT 1) as category_name, 
             (SELECT c.slug FROM categories c JOIN category_product cp ON cp.category_id = c.id WHERE cp.product_id = p.id LIMIT 1) as category_slug, 
             b.name as brand_name 
             FROM products p
             LEFT JOIN brands b ON p.brand_id = b.id
             WHERE p.slug = ? AND p.status = 'published'",
            [$slug]
        );

        if (!$product) {
            $this->redirect('/404');
        }

        // Fetch variants
        $variants = $this->db->fetchAll("SELECT * FROM product_variants WHERE product_id = ?", [$product['id']]);
        
        // Fetch images
        $images = $this->db->fetchAll("SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC", [$product['id']]);

        // Fetch related products
        $relatedProducts = [];
        if (!empty($product['category_slug'])) {
            $categoryId = $this->db->fetchOne("SELECT id FROM categories WHERE slug = ?", [$product['category_slug']])['id'] ?? 0;
            if ($categoryId) {
                $relatedProducts = $this->db->fetchAll(
                    "SELECT p.* FROM products p 
                     JOIN category_product cp ON cp.product_id = p.id
                     WHERE cp.category_id = ? AND p.id != ? AND p.status = 'published' LIMIT 4",
                    [$categoryId, $product['id']]
                );
            }
        }

        // Fetch reviews
        $reviews = $this->db->fetchAll(
            "SELECT r.*, u.first_name, u.last_name 
             FROM product_reviews r 
             JOIN users u ON r.user_id = u.id 
             WHERE r.product_id = ? AND r.status = 'approved' 
             ORDER BY r.created_at DESC",
            [$product['id']]
        );

        $flash = $this->getFlash();

        $pageTitle = $product['name'];
        $this->render('customer/shop/show', compact('pageTitle', 'product', 'variants', 'images', 'relatedProducts', 'reviews', 'flash'));
    }
}
