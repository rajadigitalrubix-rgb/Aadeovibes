<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Admin NewArrivalController
 * Manages the "New Arrivals" section products
 */
class NewArrivalController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        $products = $this->db->fetchAll(
            "SELECT p.id, p.name, c.name AS category_name, p.status, p.stock_quantity
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
             ORDER BY c.name, p.name"
        );
        
        $assigned = $this->db->fetchAll("SELECT product_id FROM new_arrivals");
        $assignedIds = array_column($assigned, 'product_id');

        $pageTitle = 'Manage New Arrivals';
        $flash = $this->getFlash();
        $this->render('admin/new-arrivals/index', compact('pageTitle', 'products', 'assignedIds', 'flash'));
    }

    public function store(): void
    {
        $this->validateCsrf();

        $productIds = array_map('intval', $_POST['product_ids'] ?? []);

        try {
            $this->db->execute("DELETE FROM new_arrivals");
            foreach ($productIds as $pid) {
                if ($pid > 0) {
                    $this->db->insert(
                        "INSERT IGNORE INTO new_arrivals (product_id) VALUES (?)",
                        [$pid]
                    );
                }
            }
            $this->flash('success', 'New Arrivals updated successfully.');
        } catch (\Exception $e) {
            $this->flash('error', 'Failed to update New Arrivals.');
        }

        $this->redirect('/admin/new-arrivals');
    }
}
