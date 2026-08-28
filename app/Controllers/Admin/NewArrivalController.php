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
            "SELECT p.id, p.name, p.status, p.is_new_arrival
             FROM products p
             WHERE p.status = 'published'
             ORDER BY p.name"
        );
        
        $assignedIds = [];
        foreach ($products as $p) {
            if ($p['is_new_arrival']) {
                $assignedIds[] = $p['id'];
            }
        }

        $pageTitle = 'Manage New Arrivals';
        $flash = $this->getFlash();
        $this->render('admin/new-arrivals/index', compact('pageTitle', 'products', 'assignedIds', 'flash'));
    }

    public function store(): void
    {
        $this->validateCsrf();

        $productIds = array_map('intval', $_POST['product_ids'] ?? []);

        try {
            // Reset all to 0
            $this->db->execute("UPDATE products SET is_new_arrival = 0");
            
            // Set selected to 1
            if (!empty($productIds)) {
                $placeholders = str_repeat('?,', count($productIds) - 1) . '?';
                $this->db->execute(
                    "UPDATE products SET is_new_arrival = 1 WHERE id IN ($placeholders)",
                    $productIds
                );
            }
            $this->flash('success', 'New Arrivals updated successfully.');
        } catch (\Exception $e) {
            $this->flash('error', 'Failed to update New Arrivals: ' . $e->getMessage());
        }

        $this->redirect('/admin/new-arrivals');
    }
}
