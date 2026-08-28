<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Admin;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Admin ReviewController
 */
class ReviewController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireAdmin();
    }

    public function index(): void
    {
        $reviews = $this->db->fetchAll(
            "SELECT r.*, p.name as product_name, u.first_name, u.last_name 
             FROM product_reviews r
             JOIN products p ON r.product_id = p.id
             JOIN users u ON r.user_id = u.id
             ORDER BY r.created_at DESC"
        );

        $pageTitle = 'Manage Reviews';
        $flash = $this->getFlash();

        $this->render('admin/reviews/index', compact('pageTitle', 'reviews', 'flash'));
    }

    public function approve(string $id): void
    {
        $this->validateCsrf();
        
        $this->db->execute(
            "UPDATE product_reviews SET status = 'approved', updated_at = NOW() WHERE id = ?",
            [$id]
        );

        $this->flash('success', 'Review approved.');
        $this->redirect('/admin/reviews');
    }

    public function reject(string $id): void
    {
        $this->validateCsrf();
        
        $this->db->execute(
            "UPDATE product_reviews SET status = 'rejected', updated_at = NOW() WHERE id = ?",
            [$id]
        );

        $this->flash('success', 'Review rejected.');
        $this->redirect('/admin/reviews');
    }
}
