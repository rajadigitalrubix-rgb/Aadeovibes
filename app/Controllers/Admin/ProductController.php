<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * ProductController
 * Manages products, their variants, and images.
 */
class ProductController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        $products = $this->db->fetchAll(
            'SELECT p.*, c.name as category_name, b.name as brand_name
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN brands b ON p.brand_id = b.id
             ORDER BY p.created_at DESC'
        );

        $pageTitle = 'Manage Products';
        $flash = $this->getFlash();

        $this->render('admin/products/index', compact('pageTitle', 'products', 'flash'));
    }

    public function create(): void
    {
        $categories = $this->db->fetchAll('SELECT id, name FROM categories ORDER BY name');
        $brands = $this->db->fetchAll('SELECT id, name FROM brands ORDER BY name');
        
        $pageTitle = 'Add Product';
        $this->render('admin/products/form', compact('pageTitle', 'categories', 'brands'));
    }

    public function store(): void
    {
        $this->validateCsrf();

        // Standard fields
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $brandId = !empty($_POST['brand_id']) ? (int)$_POST['brand_id'] : null;
        $sku = trim($_POST['sku'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $compareAtPrice = !empty($_POST['compare_at_price']) ? (float)$_POST['compare_at_price'] : null;
        $description = trim($_POST['description'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        
        if (empty($name) || empty($slug) || empty($sku) || $price <= 0) {
            $this->flash('error', 'Name, slug, SKU, and a valid price are required.');
            $this->redirect('/admin/products/create');
        }

        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        }

        try {
            $this->db->pdo->beginTransaction();

            $this->db->insert(
                'INSERT INTO products (category_id, brand_id, name, slug, sku, description, price, compare_at_price, is_active) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$categoryId, $brandId, $name, $slug, $sku, $description, $price, $compareAtPrice, $isActive]
            );
            $productId = (int)$this->db->pdo->lastInsertId();

            // Handle image uploads (simple version for now)
            // In a real app, you'd process $_FILES here. 
            // For now, we rely on a placeholder or handle it in a separate step/API.

            // Handle variants (sizes/colors) - we will build out a separate API/view for this
            // for complex inventory management, but for MVP we just establish the product.

            $this->db->pdo->commit();
            
            $this->flash('success', 'Product created successfully.');
            $this->redirect('/admin/products');
        } catch (\Exception $e) {
            $this->db->pdo->rollBack();
            $this->flash('error', 'Error creating product. SKU or slug might already exist.');
            $this->redirect('/admin/products/create');
        }
    }

    public function edit(int $id): void
    {
        $product = $this->db->fetchOne('SELECT * FROM products WHERE id = ?', [$id]);
        if (!$product) {
            $this->flash('error', 'Product not found.');
            $this->redirect('/admin/products');
        }

        $categories = $this->db->fetchAll('SELECT id, name FROM categories ORDER BY name');
        $brands = $this->db->fetchAll('SELECT id, name FROM brands ORDER BY name');
        
        // Fetch images and variants
        $images = $this->db->fetchAll('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order', [$id]);
        $variants = $this->db->fetchAll('SELECT * FROM product_variants WHERE product_id = ?', [$id]);

        $pageTitle = 'Edit Product';
        $this->render('admin/products/form', compact('pageTitle', 'product', 'categories', 'brands', 'images', 'variants'));
    }

    public function update(int $id): void
    {
        $this->validateCsrf();

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $brandId = !empty($_POST['brand_id']) ? (int)$_POST['brand_id'] : null;
        $sku = trim($_POST['sku'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $compareAtPrice = !empty($_POST['compare_at_price']) ? (float)$_POST['compare_at_price'] : null;
        $description = trim($_POST['description'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        
        if (empty($name) || empty($slug) || empty($sku) || $price <= 0) {
            $this->flash('error', 'Name, slug, SKU, and a valid price are required.');
            $this->redirect("/admin/products/$id/edit");
        }

        try {
            $this->db->execute(
                'UPDATE products SET category_id = ?, brand_id = ?, name = ?, slug = ?, sku = ?, description = ?, price = ?, compare_at_price = ?, is_active = ?, updated_at = NOW() WHERE id = ?',
                [$categoryId, $brandId, $name, $slug, $sku, $description, $price, $compareAtPrice, $isActive, $id]
            );
            $this->flash('success', 'Product updated successfully.');
            $this->redirect('/admin/products');
        } catch (\Exception $e) {
            $this->flash('error', 'Error updating product. SKU or slug might already exist.');
            $this->redirect("/admin/products/$id/edit");
        }
    }

    public function delete(int $id): void
    {
        $this->validateCsrf();
        
        // DB constraints usually handle cascading deletes for images/variants if setup correctly,
        // otherwise we'd manually delete them here.
        try {
            $this->db->execute('DELETE FROM products WHERE id = ?', [$id]);
            $this->flash('success', 'Product deleted successfully.');
        } catch (\Exception $e) {
            $this->flash('error', 'Cannot delete this product (it may be linked to orders).');
        }
        $this->redirect('/admin/products');
    }
}
