<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * Customer ReviewController
 */
class ReviewController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireLogin();
    }

    public function store(string $productId): void
    {
        $this->validateCsrf();
        
        $userId = $_SESSION['user_id'];
        $rating = (int)($_POST['rating'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $comment = trim($_POST['comment'] ?? '');
        
        if ($rating < 1 || $rating > 5) {
            $this->flash('error', 'Please provide a valid rating between 1 and 5.');
            $this->redirect('/product/' . $this->getProductSlug($productId));
        }

        // Check if user has purchased this product (optional but good practice)
        $hasPurchased = $this->db->fetchOne(
            "SELECT 1 FROM orders o 
             JOIN order_items oi ON o.id = oi.order_id 
             WHERE o.user_id = ? AND oi.product_id = ? AND o.status = 'completed' LIMIT 1",
            [$userId, $productId]
        );

        if (!$hasPurchased) {
            $this->flash('error', 'You can only review products you have purchased.');
            $this->redirect('/product/' . $this->getProductSlug($productId));
        }

        // Check if already reviewed
        $existing = $this->db->fetchOne(
            "SELECT id FROM product_reviews WHERE user_id = ? AND product_id = ?",
            [$userId, $productId]
        );

        if ($existing) {
            $this->flash('error', 'You have already reviewed this product.');
            $this->redirect('/product/' . $this->getProductSlug($productId));
        }

        $this->db->insert(
            "INSERT INTO product_reviews (product_id, user_id, rating, title, comment, status) 
             VALUES (?, ?, ?, ?, ?, 'pending')",
            [$productId, $userId, $rating, $title, $comment]
        );

        $this->flash('success', 'Your review has been submitted and is awaiting approval.');
        $this->redirect('/product/' . $this->getProductSlug($productId));
    }

    private function getProductSlug(string $productId): string
    {
        $product = $this->db->fetchOne("SELECT slug FROM products WHERE id = ?", [$productId]);
        return $product ? $product['slug'] : '';
    }
}
