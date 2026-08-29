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
        $products = [];

        try {
            $products = $this->db->fetchAll(
                "SELECT p.id, p.name, p.slug, p.base_price, p.sale_price, p.badge,
                        p.average_rating, p.review_count, p.is_new_arrival, p.is_best_seller,
                        b.name AS brand_name,
                        (SELECT url FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) AS image
                 FROM products p
                 LEFT JOIN brands b ON b.id = p.brand_id
                 JOIN wishlists w ON p.id = w.product_id
                 WHERE w.user_id = ? AND p.status = 'published'
                 ORDER BY w.created_at DESC",
                [$userId]
            );
        } catch (\Exception $e) {
            error_log('WishlistController::index error: ' . $e->getMessage());
            $products = [];
        }

        $pageTitle = 'My Wishlist';
        $flash = $this->getFlash();

        $this->render('customer/wishlist/index', compact('pageTitle', 'products', 'flash'));
    }

    public function add(): void
    {
        $this->validateCsrf();
        $userId    = $_SESSION['user_id'];
        $productId = (int)($_POST['product_id'] ?? 0);

        if ($productId <= 0) {
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/shop');
        }

        try {
            // Check if already in wishlist
            $exists = $this->db->fetchOne(
                "SELECT id FROM wishlists WHERE user_id = ? AND product_id = ?",
                [$userId, $productId]
            );

            if (!$exists) {
                $this->db->insert(
                    "INSERT INTO wishlists (user_id, product_id) VALUES (?, ?)",
                    [$userId, $productId]
                );
                $this->flash('success', 'Product added to your wishlist.');
            } else {
                $this->flash('info', 'Product is already in your wishlist.');
            }
        } catch (\Exception $e) {
            error_log('WishlistController::add error: ' . $e->getMessage());
            $this->flash('error', 'Could not add to wishlist. Please try again.');
        }

        $this->redirect($_SERVER['HTTP_REFERER'] ?? '/shop');
    }

    public function remove(): void
    {
        $this->validateCsrf();
        $userId    = $_SESSION['user_id'];
        $productId = (int)($_POST['product_id'] ?? 0);

        if ($productId > 0) {
            try {
                $this->db->execute(
                    "DELETE FROM wishlists WHERE user_id = ? AND product_id = ?",
                    [$userId, $productId]
                );
                $this->flash('success', 'Product removed from your wishlist.');
            } catch (\Exception $e) {
                error_log('WishlistController::remove error: ' . $e->getMessage());
                $this->flash('error', 'Could not remove from wishlist.');
            }
        }

        $this->redirect('/wishlist');
    }
}
