<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Core\BaseController;

/**
 * CartController
 * Handles shopping cart operations using session.
 */
class CartController extends BaseController
{
    public function index(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        $cartItems = [];
        $subtotal = 0;

        if (!empty($cart)) {
            $productIds = [];
            foreach ($cart as $item) {
                $productIds[] = $item['product_id'];
            }
            $productIds = array_unique($productIds);
            
            $placeholders = implode(',', array_fill(0, count($productIds), '?'));
            
            $products = $this->db->fetchAll(
                "SELECT id, name, slug, base_price, sale_price FROM products WHERE id IN ($placeholders) AND status = 'published'",
                $productIds
            );

            // Re-index by ID for quick lookup
            $productsById = [];
            foreach ($products as $p) {
                $productsById[$p['id']] = $p;
            }

            foreach ($cart as $cartKey => $itemData) {
                $productId = $itemData['product_id'];
                if (isset($productsById[$productId])) {
                    $product = $productsById[$productId];
                    $quantity = (int)$itemData['quantity'];
                    $color = $itemData['color'] ?? '';
                    $size = $itemData['size'] ?? '';
                    
                    $price = $product['sale_price'] && $product['sale_price'] < $product['base_price'] ? $product['sale_price'] : $product['base_price'];
                    $lineTotal = $price * $quantity;
                    $subtotal += $lineTotal;

                    $cartItems[$cartKey] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'color' => $color,
                        'size' => $size,
                        'line_total' => $lineTotal
                    ];
                }
            }
        }

        $pageTitle = 'Shopping Cart';
        $this->render('customer/cart/index', compact('pageTitle', 'cartItems', 'subtotal'));
    }

    public function add(): void
    {
        $this->validateCsrf();

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        $color = trim($_POST['color'] ?? '');
        $size = trim($_POST['size'] ?? '');

        if ($productId <= 0 || $quantity <= 0) {
            $this->flash('error', 'Invalid product or quantity.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/shop');
        }

        // Verify product exists
        $product = $this->db->fetchOne("SELECT id, name FROM products WHERE id = ? AND status = 'active'", [$productId]);
        if (!$product) {
            $this->flash('error', 'Product not found.');
            $this->redirect('/shop');
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Using productId as key (oversimplified if same product has multiple sizes/colors, but okay for MVP)
        // A better key would be MD5 of productId + color + size
        $cartKey = $productId . '_' . $color . '_' . $size;

        if (isset($_SESSION['cart'][$cartKey])) {
            $_SESSION['cart'][$cartKey]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$cartKey] = [
                'product_id' => $productId,
                'quantity' => $quantity,
                'color' => $color,
                'size' => $size
            ];
        }

        $this->flash('success', $product['name'] . ' added to your cart.');
        $this->redirect('/cart');
    }

    public function update(): void
    {
        $this->validateCsrf();
        
        $updates = $_POST['quantity'] ?? [];
        if (isset($_SESSION['cart']) && is_array($updates)) {
            foreach ($updates as $cartKey => $quantity) {
                $quantity = (int)$quantity;
                if ($quantity <= 0) {
                    unset($_SESSION['cart'][$cartKey]);
                } elseif (isset($_SESSION['cart'][$cartKey])) {
                    $_SESSION['cart'][$cartKey]['quantity'] = $quantity;
                }
            }
        }
        
        $this->flash('success', 'Cart updated successfully.');
        $this->redirect('/cart');
    }

    public function applyCoupon(): void
    {
        $this->validateCsrf();
        
        $code = strtoupper(trim($_POST['coupon_code'] ?? ''));
        
        if (empty($code)) {
            $this->flash('error', 'Please enter a coupon code.');
            $this->redirect('/cart');
        }

        $coupon = $this->db->fetchOne(
            "SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND (expires_at IS NULL OR expires_at > NOW()) AND (starts_at IS NULL OR starts_at <= NOW())",
            [$code]
        );

        if (!$coupon) {
            $this->flash('error', 'Invalid or expired coupon code.');
            $this->redirect('/cart');
        }

        // Basic validation passed, store in session
        $_SESSION['applied_coupon'] = $coupon;
        $this->flash('success', 'Coupon applied successfully!');
        $this->redirect('/cart');
    }

    public function remove(string $cartKey): void
    {
        // For simplicity using GET to remove (though technically should be POST, we'll allow GET for easy link)
        if (isset($_SESSION['cart'][$cartKey])) {
            unset($_SESSION['cart'][$cartKey]);
            $this->flash('success', 'Item removed from cart.');
        }
        $this->redirect('/cart');
    }
}
