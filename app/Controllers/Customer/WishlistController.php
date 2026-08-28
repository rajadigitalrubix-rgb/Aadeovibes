<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * WishlistController
 */
class WishlistController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireLogin();
    }

    public function index(): void
    {
        $userId = $_SESSION['user_id'];
        
        $products = $this->db->fetchAll(
            "SELECT p.* 
             FROM products p
             JOIN wishlists w ON p.id = w.product_id
             WHERE w.user_id = ? AND p.status = 'published'
             ORDER BY w.created_at DESC",
            [$userId]
        );

        $pageTitle = 'My Wishlist';
        $flash = $this->getFlash();

        $this->render('customer/wishlist/index', compact('pageTitle', 'products', 'flash'));
    }

    public function add(): void
    {
        $this->validateCsrf();
        $userId = $_SESSION['user_id'];
        $productId = (int)($_POST['product_id'] ?? 0);

        if ($productId > 0) {
            // Check if already in wishlist
            $exists = $this->db->fetchOne("SELECT id FROM wishlists WHERE user_id = ? AND product_id = ?", [$userId, $productId]);
            
            if (!$exists) {
                $this->db->insert(
                    "INSERT INTO wishlists (user_id, product_id) VALUES (?, ?)",
                    [$userId, $productId]
                );
                $this->flash('success', 'Product added to your wishlist.');
            } else {
                $this->flash('info', 'Product is already in your wishlist.');
            }
        }
        
        $this->redirect($_SERVER['HTTP_REFERER'] ?? '/shop');
    }

    public function remove(): void
    {
        $this->validateCsrf();
        $userId = $_SESSION['user_id'];
        $productId = (int)($_POST['product_id'] ?? 0);

        if ($productId > 0) {
            $this->db->execute(
                "DELETE FROM wishlists WHERE user_id = ? AND product_id = ?",
                [$userId, $productId]
            );
            $this->flash('success', 'Product removed from your wishlist.');
        }
        
        $this->redirect('/wishlist');
    }
}
