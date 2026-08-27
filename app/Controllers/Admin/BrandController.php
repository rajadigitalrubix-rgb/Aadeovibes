<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * BrandController
 * Manages product brands.
 */
class BrandController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        // Fetch brands with product count
        $brands = $this->db->fetchAll(
            'SELECT b.*, 
                    (SELECT COUNT(id) FROM products WHERE brand_id = b.id) as product_count
             FROM brands b
             ORDER BY b.name ASC'
        );

        $pageTitle = 'Manage Brands';
        $flash = $this->getFlash();

        $this->render('admin/brands/index', compact('pageTitle', 'brands', 'flash'));
    }

    public function create(): void
    {
        $pageTitle = 'Add Brand';
        $this->render('admin/brands/form', compact('pageTitle'));
    }

    public function store(): void
    {
        $this->validateCsrf();

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        
        if (empty($name) || empty($slug)) {
            $this->flash('error', 'Name and slug are required.');
            $this->redirect('/admin/brands/create');
        }

        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        }

        try {
            $this->db->insert(
                'INSERT INTO brands (name, slug, description, is_active) VALUES (?, ?, ?, ?)',
                [$name, $slug, $description, $isActive]
            );
            $this->flash('success', 'Brand created successfully.');
            $this->redirect('/admin/brands');
        } catch (\Exception $e) {
            $this->flash('error', 'Error creating brand. Slug might already exist.');
            $this->redirect('/admin/brands/create');
        }
    }

    public function edit(int $id): void
    {
        $brand = $this->db->fetchOne('SELECT * FROM brands WHERE id = ?', [$id]);
        if (!$brand) {
            $this->flash('error', 'Brand not found.');
            $this->redirect('/admin/brands');
        }

        $pageTitle = 'Edit Brand';
        $this->render('admin/brands/form', compact('pageTitle', 'brand'));
    }

    public function update(int $id): void
    {
        $this->validateCsrf();

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        
        if (empty($name) || empty($slug)) {
            $this->flash('error', 'Name and slug are required.');
            $this->redirect("/admin/brands/$id/edit");
        }

        try {
            $this->db->execute(
                'UPDATE brands SET name = ?, slug = ?, description = ?, is_active = ?, updated_at = NOW() WHERE id = ?',
                [$name, $slug, $description, $isActive, $id]
            );
            $this->flash('success', 'Brand updated successfully.');
            $this->redirect('/admin/brands');
        } catch (\Exception $e) {
            $this->flash('error', 'Error updating brand. Slug might already exist.');
            $this->redirect("/admin/brands/$id/edit");
        }
    }

    public function delete(int $id): void
    {
        $this->validateCsrf();
        
        // Check for products
        $productCount = $this->db->fetchOne('SELECT COUNT(*) as cnt FROM products WHERE brand_id = ?', [$id])['cnt'];
        if ($productCount > 0) {
            $this->flash('error', 'Cannot delete brand because it is assigned to products.');
            $this->redirect('/admin/brands');
        }

        $this->db->execute('DELETE FROM brands WHERE id = ?', [$id]);
        $this->flash('success', 'Brand deleted successfully.');
        $this->redirect('/admin/brands');
    }
}
