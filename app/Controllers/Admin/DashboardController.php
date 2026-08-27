<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * DashboardController
 * Handles the main admin dashboard view.
 */
class DashboardController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        // Ensure only admin/staff can access
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        // Fetch KPI stats
        $stats = [
            'total_sales'    => $this->db->fetchOne('SELECT SUM(total_amount) as total FROM orders WHERE status != ?', ['cancelled'])['total'] ?? 0,
            'total_orders'   => $this->db->fetchOne('SELECT COUNT(id) as count FROM orders')['count'] ?? 0,
            'total_products' => $this->db->fetchOne('SELECT COUNT(id) as count FROM products')['count'] ?? 0,
            'total_users'    => $this->db->fetchOne('SELECT COUNT(id) as count FROM users WHERE role = ?', ['customer'])['count'] ?? 0,
        ];

        // Fetch recent orders
        $recentOrders = $this->db->fetchAll(
            'SELECT o.id, o.order_number, o.total_amount, o.status, o.created_at, 
                    u.first_name, u.last_name 
             FROM orders o 
             LEFT JOIN users u ON o.user_id = u.id 
             ORDER BY o.created_at DESC 
             LIMIT 5'
        );

        $pageTitle = 'Dashboard';
        $flash = $this->getFlash();

        $this->render('admin/dashboard/index', compact('pageTitle', 'stats', 'recentOrders', 'flash'));
    }
}
