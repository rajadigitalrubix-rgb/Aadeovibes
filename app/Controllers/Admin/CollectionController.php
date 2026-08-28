<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Admin CollectionController
 * Manages curated collections shown on homepage "Best Collection" section.
 */
class CollectionController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        $collections = $this->db->fetchAll(
            "SELECT c.*, COUNT(cp.product_id) AS product_count
             FROM collections c
             LEFT JOIN collection_products cp ON cp.collection_id = c.id
             GROUP BY c.id
             ORDER BY c.sort_order ASC, c.created_at DESC"
        );

        $pageTitle = 'Manage Collections';
        $flash = $this->getFlash();
        $this->render('admin/collections/index', compact('pageTitle', 'collections', 'flash'));
    }

    public function create(): void
    {
        $products = $this->db->fetchAll(
            "SELECT p.id, p.name, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
             ORDER BY c.name, p.name"
        );

        $pageTitle = 'Create Collection';
        $flash = $this->getFlash();
        $this->render('admin/collections/create', compact('pageTitle', 'products', 'flash'));
    }

    public function store(): void
    {
        $this->validateCsrf();

        $name      = trim($_POST['name'] ?? '');
        $type      = trim($_POST['type'] ?? 'day_wear');
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive  = isset($_POST['is_active']) ? 1 : 0;
        $productIds = array_map('intval', $_POST['product_ids'] ?? []);

        if (!$name) {
            $this->flash('error', 'Collection name is required.');
            $this->redirect('/admin/collections/create');
        }

        $slug = $this->makeSlug($name);

        $this->db->insert(
            "INSERT INTO collections (name, slug, type, is_active, sort_order) VALUES (?, ?, ?, ?, ?)",
            [$name, $slug, $type, $isActive, $sortOrder]
        );
        $collectionId = (int)$this->db->getPdo()->lastInsertId();

        foreach ($productIds as $pid) {
            if ($pid > 0) {
                $this->db->insert(
                    "INSERT IGNORE INTO collection_products (collection_id, product_id) VALUES (?, ?)",
                    [$collectionId, $pid]
                );
            }
        }

        $this->flash('success', "Collection \"{$name}\" created successfully.");
        $this->redirect('/admin/collections');
    }

    public function edit(int $id): void
    {
        $collection = $this->db->fetchOne("SELECT * FROM collections WHERE id = ?", [$id]);
        if (!$collection) {
            $this->flash('error', 'Collection not found.');
            $this->redirect('/admin/collections');
        }

        $products = $this->db->fetchAll(
            "SELECT p.id, p.name, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
             ORDER BY c.name, p.name"
        );

        $assignedIds = array_column(
            $this->db->fetchAll(
                "SELECT product_id FROM collection_products WHERE collection_id = ?",
                [$id]
            ),
            'product_id'
        );

        $pageTitle = 'Edit Collection';
        $flash = $this->getFlash();
        $this->render('admin/collections/edit', compact('pageTitle', 'collection', 'products', 'assignedIds', 'flash'));
    }

    public function update(int $id): void
    {
        $this->validateCsrf();

        $name      = trim($_POST['name'] ?? '');
        $type      = trim($_POST['type'] ?? 'day_wear');
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive  = isset($_POST['is_active']) ? 1 : 0;
        $productIds = array_map('intval', $_POST['product_ids'] ?? []);

        if (!$name) {
            $this->flash('error', 'Collection name is required.');
            $this->redirect('/admin/collections/' . $id . '/edit');
        }

        $this->db->execute(
            "UPDATE collections SET name = ?, type = ?, is_active = ?, sort_order = ?, updated_at = NOW() WHERE id = ?",
            [$name, $type, $isActive, $sortOrder, $id]
        );

        // Sync products
        $this->db->query("DELETE FROM collection_products WHERE collection_id = ?", [$id]);
        foreach ($productIds as $pid) {
            if ($pid > 0) {
                $this->db->insert(
                    "INSERT IGNORE INTO collection_products (collection_id, product_id) VALUES (?, ?)",
                    [$id, $pid]
                );
            }
        }

        $this->flash('success', "Collection updated successfully.");
        $this->redirect('/admin/collections');
    }

    public function delete(int $id): void
    {
        $this->validateCsrf();
        $this->db->query("DELETE FROM collection_products WHERE collection_id = ?", [$id]);
        $this->db->query("DELETE FROM collections WHERE id = ?", [$id]);
        $this->flash('success', 'Collection deleted.');
        $this->redirect('/admin/collections');
    }

    private function makeSlug(string $name): string
    {
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $name));
        $slug = trim($slug, '-');
        // Ensure unique
        $base = $slug;
        $i = 1;
        while ($this->db->fetchOne("SELECT id FROM collections WHERE slug = ?", [$slug])) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
