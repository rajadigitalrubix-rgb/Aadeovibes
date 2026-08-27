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
                    (SELECT COUNT(id) FROM products WHERE category_id = c.id) as product_count,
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
        
        $pageTitle = 'Add Category';
        $this->render('admin/categories/form', compact('pageTitle', 'parents'));
    }

    public function store(): void
    {
        $this->validateCsrf();

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $parentId = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        $description = trim($_POST['description'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        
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
                'INSERT INTO categories (name, slug, parent_id, description, is_active) VALUES (?, ?, ?, ?, ?)',
                [$name, $slug, $parentId, $description, $isActive]
            );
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
        
        $pageTitle = 'Edit Category';
        $this->render('admin/categories/form', compact('pageTitle', 'category', 'parents'));
    }

    public function update(int $id): void
    {
        $this->validateCsrf();

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $parentId = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        $description = trim($_POST['description'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        
        if (empty($name) || empty($slug)) {
            $this->flash('error', 'Name and slug are required.');
            $this->redirect("/admin/categories/$id/edit");
        }

        try {
            $this->db->execute(
                'UPDATE categories SET name = ?, slug = ?, parent_id = ?, description = ?, is_active = ?, updated_at = NOW() WHERE id = ?',
                [$name, $slug, $parentId, $description, $isActive, $id]
            );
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
        $productCount = $this->db->fetchOne('SELECT COUNT(*) as cnt FROM products WHERE category_id = ?', [$id])['cnt'];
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
