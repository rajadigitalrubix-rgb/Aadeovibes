<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Customer OrderController
 */
class OrderController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireLogin();
    }

    public function index(): void
    {
        $userId = $_SESSION['user_id'];
        
        $orders = $this->db->fetchAll(
            "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC",
            [$userId]
        );

        $pageTitle = 'My Orders';
        $this->render('customer/orders/index', compact('pageTitle', 'orders'));
    }

    public function show(string $id): void
    {
        $userId = $_SESSION['user_id'];
        
        $order = $this->db->fetchOne(
            "SELECT * FROM orders WHERE id = ? AND user_id = ?",
            [$id, $userId]
        );

        if (!$order) {
            $this->redirect('/account');
        }

        $items = $this->db->fetchAll(
            "SELECT * FROM order_items WHERE order_id = ?",
            [$id]
        );

        $pageTitle = 'Order ' . $order['order_number'];
        $flash = $this->getFlash();

        $this->render('customer/orders/show', compact('pageTitle', 'order', 'items', 'flash'));
    }

    public function cancel(string $id): void
    {
        $this->validateCsrf();
        $userId = $_SESSION['user_id'];
        
        $order = $this->db->fetchOne(
            "SELECT * FROM orders WHERE id = ? AND user_id = ?",
            [$id, $userId]
        );

        if (!$order || $order['status'] !== 'pending') {
            $this->flash('error', 'This order cannot be cancelled.');
            $this->redirect('/account/orders/' . $id);
        }

        $this->db->execute(
            "UPDATE orders SET status = 'cancelled', updated_at = NOW() WHERE id = ?",
            [$id]
        );

        $this->flash('success', 'Order cancelled successfully.');
        $this->redirect('/account/orders/' . $id);
    }
}
