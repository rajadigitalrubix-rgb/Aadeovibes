<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Admin ReportController
 */
class ReportController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        // Simple monthly sales report for the current year
        $currentYear = date('Y');
        
        $salesData = $this->db->fetchAll("
            SELECT MONTH(created_at) as month, 
                   COUNT(id) as total_orders, 
                   SUM(total_amount) as total_revenue
            FROM orders 
            WHERE YEAR(created_at) = ? AND status != 'cancelled'
            GROUP BY MONTH(created_at)
            ORDER BY MONTH(created_at) ASC
        ", [$currentYear]);

        // Top selling products
        $topProducts = $this->db->fetchAll("
            SELECT p.name, SUM(oi.quantity) as units_sold, SUM(oi.price * oi.quantity) as revenue
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.id
            JOIN products p ON oi.product_id = p.id
            WHERE o.status != 'cancelled'
            GROUP BY p.id
            ORDER BY units_sold DESC
            LIMIT 10
        ");

        $pageTitle = 'Reports & Analytics';
        $flash = $this->getFlash();

        $this->render('admin/reports/index', compact('pageTitle', 'salesData', 'topProducts', 'currentYear', 'flash'));
    }
}
