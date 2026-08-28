<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Admin ReturnController
 */
class ReturnController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        // For simplicity, returns are represented by orders with status = 'cancelled' or 'refunded'
        // In a more complex system, there would be a dedicated returns table.
        // Let's assume we manage cancelled orders here as "returns".
        $returns = $this->db->fetchAll("
            SELECT o.*, u.first_name, u.last_name, u.email 
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE o.status IN ('cancelled', 'refunded')
            ORDER BY o.updated_at DESC
        ");

        $pageTitle = 'Returns Management';
        $flash = $this->getFlash();

        $this->render('admin/returns/index', compact('pageTitle', 'returns', 'flash'));
    }

    public function process(string $id): void
    {
        $this->validateCsrf();
        
        $action = $_POST['action'] ?? '';
        
        if ($action === 'refund') {
            $this->db->execute("UPDATE orders SET status = 'refunded', updated_at = NOW() WHERE id = ?", [$id]);
            $this->flash('success', 'Order marked as refunded.');
        } else {
            $this->flash('error', 'Invalid action.');
        }

        $this->redirect('/admin/returns');
    }
}
