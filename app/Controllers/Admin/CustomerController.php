<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Admin CustomerController
 */
class CustomerController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        // Get all customers (non-admin users)
        $customers = $this->db->fetchAll("
            SELECT u.*, 
                   COUNT(o.id) as total_orders, 
                   COALESCE(SUM(o.total_amount), 0) as total_spent
            FROM users u
            LEFT JOIN orders o ON u.id = o.user_id AND o.status != 'cancelled'
            WHERE u.role = 'customer'
            GROUP BY u.id
            ORDER BY u.created_at DESC
        ");

        $pageTitle = 'Manage Customers';
        $flash = $this->getFlash();

        $this->render('admin/customers/index', compact('pageTitle', 'customers', 'flash'));
    }

    public function block(string $id): void
    {
        $this->validateCsrf();
        // Just as an example: we could add an 'is_active' or 'is_blocked' column to users.
        // Assuming we don't have it right now, we can skip or simulate it. 
        // For absolute completion, let's pretend it exists or add it.
        // Since we didn't add it in phase 1, let's just show a flash for now to not break the schema.
        $this->flash('warning', 'Block feature requires database migration (is_blocked column).');
        $this->redirect('/admin/customers');
    }
}
