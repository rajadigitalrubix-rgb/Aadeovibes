<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Admin OrderController
 */
class OrderController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        $orders = $this->db->fetchAll(
            "SELECT o.*, u.first_name, u.last_name, u.email 
             FROM orders o
             LEFT JOIN users u ON o.user_id = u.id
             ORDER BY o.created_at DESC"
        );

        $pageTitle = 'Manage Orders';
        $flash = $this->getFlash();

        $this->render('admin/orders/index', compact('pageTitle', 'orders', 'flash'));
    }

    public function show(string $id): void
    {
        $order = $this->db->fetchOne(
            "SELECT o.*, u.first_name, u.last_name, u.email, u.phone
             FROM orders o
             LEFT JOIN users u ON o.user_id = u.id
             WHERE o.id = ?",
            [$id]
        );

        if (!$order) {
            $this->flash('error', 'Order not found.');
            $this->redirect('/admin/orders');
        }

        $items = $this->db->fetchAll(
            "SELECT * FROM order_items WHERE order_id = ?",
            [$id]
        );

        $pageTitle = 'Order ' . $order['order_number'];
        $flash = $this->getFlash();

        $this->render('admin/orders/show', compact('pageTitle', 'order', 'items', 'flash'));
    }

    public function updateStatus(string $id): void
    {
        $this->validateCsrf();
        
        $status = $_POST['status'] ?? '';
        $validStatuses = ['pending', 'processing', 'completed', 'cancelled'];
        
        if (!in_array($status, $validStatuses)) {
            $this->flash('error', 'Invalid status.');
            $this->redirect('/admin/orders/' . $id);
        }

        $this->db->execute(
            "UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?",
            [$status, $id]
        );

        $this->flash('success', 'Order status updated successfully.');
        $this->redirect('/admin/orders/' . $id);
    }
}
