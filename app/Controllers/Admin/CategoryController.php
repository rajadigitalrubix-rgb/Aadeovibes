<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * CategoryController
 * Manages product categories.
 */
class CategoryController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        // Fetch categories with product count
        $categories = $this->db->fetchAll(
            'SELECT c.*, 
                    (SELECT COUNT(DISTINCT p.id) FROM products p WHERE p.category_id = c.id OR EXISTS (SELECT 1 FROM category_product cp WHERE cp.product_id = p.id AND cp.category_id = c.id)) as product_count,
                    p.name as parent_name
             FROM categories c
             LEFT JOIN categories p ON c.parent_id = p.id
             ORDER BY c.parent_id ASC, c.sort_order ASC'
        );

        $pageTitle = 'Manage Categories';
        $flash = $this->getFlash();

        $this->render('admin/categories/index', compact('pageTitle', 'categories', 'flash'));
    }

    public function create(): void
    {
        // Fetch potential parents
        $parents = $this->db->fetchAll('SELECT id, name FROM categories WHERE parent_id IS NULL ORDER BY name');
        
        $products = $this->db->fetchAll(
            "SELECT p.id, p.name
             FROM products p
             WHERE p.status = 'published'
             ORDER BY p.name"
        );
        $assignedIds = [];
        
        $pageTitle = 'Add Category';
        $this->render('admin/categories/form', compact('pageTitle', 'parents', 'products', 'assignedIds'));
    }

    public function store(): void
    {
        $this->validateCsrf();

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $parentId = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        $description = trim($_POST['description'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $showInCollections = isset($_POST['show_in_collections']) ? 1 : 0;
        $showInOffers = isset($_POST['show_in_offers']) ? 1 : 0;
        $showInBestSellers = isset($_POST['show_in_best_sellers']) ? 1 : 0;
        $productIds = array_map('intval', $_POST['product_ids'] ?? []);
        
        if (empty($name) || empty($slug)) {
            $this->flash('error', 'Name and slug are required.');
            $this->redirect('/admin/categories/create');
        }

        // Basic slug generation if empty (though we require it above)
        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        }

        try {
            $this->db->insert(
                'INSERT INTO categories (name, slug, parent_id, description, is_active, show_in_collections, show_in_offers, show_in_best_sellers) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [$name, $slug, $parentId, $description, $isActive, $showInCollections, $showInOffers, $showInBestSellers]
            );
            $categoryId = (int)$this->db->getPdo()->lastInsertId();

            foreach ($productIds as $pid) {
                if ($pid > 0) {
                    $this->db->insert(
                        "INSERT IGNORE INTO category_product (category_id, product_id) VALUES (?, ?)",
                        [$categoryId, $pid]
                    );
                }
            }

            $this->flash('success', 'Category created successfully.');
            $this->redirect('/admin/categories');
        } catch (\Exception $e) {
            $this->flash('error', 'Error creating category. Slug might already exist.');
            $this->redirect('/admin/categories/create');
        }
    }

    public function edit(int $id): void
    {
        $category = $this->db->fetchOne('SELECT * FROM categories WHERE id = ?', [$id]);
        if (!$category) {
            $this->flash('error', 'Category not found.');
            $this->redirect('/admin/categories');
        }

        $parents = $this->db->fetchAll('SELECT id, name FROM categories WHERE parent_id IS NULL AND id != ? ORDER BY name', [$id]);
        
        $products = $this->db->fetchAll(
            "SELECT p.id, p.name
             FROM products p
             WHERE p.status = 'published'
             ORDER BY p.name"
        );
        $assigned = $this->db->fetchAll("SELECT product_id FROM category_product WHERE category_id = ?", [$id]);
        $assignedIds = array_column($assigned, 'product_id');

        $pageTitle = 'Edit Category';
        $this->render('admin/categories/form', compact('pageTitle', 'category', 'parents', 'products', 'assignedIds'));
    }

    public function update(int $id): void
    {
        $this->validateCsrf();

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $parentId = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        $description = trim($_POST['description'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $showInCollections = isset($_POST['show_in_collections']) ? 1 : 0;
        $showInOffers = isset($_POST['show_in_offers']) ? 1 : 0;
        $showInBestSellers = isset($_POST['show_in_best_sellers']) ? 1 : 0;
        $productIds = array_map('intval', $_POST['product_ids'] ?? []);
        
        if (empty($name) || empty($slug)) {
            $this->flash('error', 'Name and slug are required.');
            $this->redirect("/admin/categories/$id/edit");
        }

        try {
            $this->db->execute(
                'UPDATE categories SET name = ?, slug = ?, parent_id = ?, description = ?, is_active = ?, show_in_collections = ?, show_in_offers = ?, show_in_best_sellers = ?, updated_at = NOW() WHERE id = ?',
                [$name, $slug, $parentId, $description, $isActive, $showInCollections, $showInOffers, $showInBestSellers, $id]
            );

            $this->db->execute("DELETE FROM category_product WHERE category_id = ?", [$id]);
            foreach ($productIds as $pid) {
                if ($pid > 0) {
                    $this->db->insert(
                        "INSERT IGNORE INTO category_product (category_id, product_id) VALUES (?, ?)",
                        [$id, $pid]
                    );
                }
            }

            $this->flash('success', 'Category updated successfully.');
            $this->redirect('/admin/categories');
        } catch (\Exception $e) {
            $this->flash('error', 'Error updating category. Slug might already exist.');
            $this->redirect("/admin/categories/$id/edit");
        }
    }

    public function delete(int $id): void
    {
        $this->validateCsrf();
        
        // Check for products
        $productCount = $this->db->fetchOne('SELECT COUNT(DISTINCT p.id) as cnt FROM products p WHERE p.category_id = ? OR EXISTS (SELECT 1 FROM category_product cp WHERE cp.product_id = p.id AND cp.category_id = ?)', [$id, $id])['cnt'];
        if ($productCount > 0) {
            $this->flash('error', 'Cannot delete category because it contains products.');
            $this->redirect('/admin/categories');
        }

        // Check for child categories
        $childCount = $this->db->fetchOne('SELECT COUNT(*) as cnt FROM categories WHERE parent_id = ?', [$id])['cnt'];
        if ($childCount > 0) {
            $this->flash('error', 'Cannot delete category because it has subcategories.');
            $this->redirect('/admin/categories');
        }

        $this->db->execute('DELETE FROM categories WHERE id = ?', [$id]);
        $this->flash('success', 'Category deleted successfully.');
        $this->redirect('/admin/categories');
    }
}
