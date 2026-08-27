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
             WHERE w.user_id = ? AND p.is_active = 1
             ORDER BY w.created_at DESC",
            [$userId]
        );

        $pageTitle = 'My Wishlist';
        $flash = $this->getFlash();

        $this->render('customer/wishlist/index', compact('pageTitle', 'products', 'flash'));
    }
}
