<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Admin InventoryController
 */
class InventoryController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        // Get products with their stock levels
        $products = $this->db->fetchAll("
            SELECT id, name, sku, stock_quantity, status 
            FROM products 
            ORDER BY stock_quantity ASC, name ASC
        ");

        $pageTitle = 'Inventory Management';
        $flash = $this->getFlash();

        $this->render('admin/inventory/index', compact('pageTitle', 'products', 'flash'));
    }

    public function update(): void
    {
        $this->validateCsrf();
        
        $updates = $_POST['stock'] ?? [];
        
        $this->db->beginTransaction();
        try {
            foreach ($updates as $productId => $quantity) {
                $this->db->update(
                    "UPDATE products SET stock_quantity = ?, updated_at = NOW() WHERE id = ?",
                    [(int)$quantity, $productId]
                );
            }
            $this->db->commit();
            $this->flash('success', 'Inventory updated successfully.');
        } catch (\Exception $e) {
            $this->db->rollBack();
            $this->flash('error', 'Error updating inventory.');
        }

        $this->redirect('/admin/inventory');
    }
}
