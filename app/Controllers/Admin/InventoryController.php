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
        // Get variants with their stock levels
        $products = $this->db->fetchAll("
            SELECT v.id, 
                   TRIM(CONCAT(p.name, ' ', COALESCE(v.color, ''), ' ', COALESCE(v.size, ''))) as name, 
                   v.sku, 
                   p.status, 
                   COALESCE(i.quantity_available, 0) as stock_quantity 
            FROM product_variants v
            JOIN products p ON v.product_id = p.id
            LEFT JOIN inventory i ON v.id = i.variant_id
            ORDER BY stock_quantity ASC, p.name ASC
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
            foreach ($updates as $variantId => $quantity) {
                $exists = $this->db->fetchOne("SELECT id FROM inventory WHERE variant_id = ?", [$variantId]);
                if ($exists) {
                    $this->db->execute(
                        "UPDATE inventory SET quantity_available = ?, updated_at = NOW() WHERE variant_id = ?",
                        [(int)$quantity, $variantId]
                    );
                } else {
                    $this->db->insert(
                        "INSERT INTO inventory (variant_id, quantity_available, low_stock_threshold) VALUES (?, ?, 5)",
                        [$variantId, (int)$quantity]
                    );
                }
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
