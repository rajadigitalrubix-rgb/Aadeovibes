<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * CheckoutController
 * Handles the checkout process and order creation.
 */
class CheckoutController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        // Require login for checkout in this implementation
        AuthMiddleware::requireLogin();
    }

    public function index(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            $this->flash('error', 'Your cart is empty.');
            $this->redirect('/cart');
        }

        $userId = $_SESSION['user_id'];
        
        // Fetch user details for auto-fill
        $user = $this->db->fetchOne("SELECT first_name, last_name, email, phone FROM users WHERE id = ?", [$userId]);

        // Calculate totals
        $cartItems = $this->getCartDetails($cart);
        $subtotal = array_sum(array_column($cartItems, 'line_total'));
        $shipping = $subtotal > 1000 ? 0 : 50; // Free shipping over 1000
        $total = $subtotal + $shipping;

        $pageTitle = 'Checkout';
        $flash = $this->getFlash();

        $this->render('customer/checkout/index', compact('pageTitle', 'user', 'cartItems', 'subtotal', 'shipping', 'total', 'flash'));
    }

    public function process(): void
    {
        $this->validateCsrf();

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            $this->redirect('/cart');
        }

        $userId = $_SESSION['user_id'];
        $paymentMethod = $_POST['payment_method'] ?? 'cod';
        
        // Shipping Address
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $pincode = trim($_POST['pincode'] ?? '');
        
        if (empty($address) || empty($city) || empty($state) || empty($pincode)) {
            $this->flash('error', 'Please fill in all shipping details.');
            $this->redirect('/checkout');
        }

        $cartItems = $this->getCartDetails($cart);
        $subtotal = array_sum(array_column($cartItems, 'line_total'));
        $shipping = $subtotal > 1000 ? 0 : 50;
        $total = $subtotal + $shipping;

        // Generate Order Number
        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

        try {
            $this->db->pdo->beginTransaction();

            // 1. Create Order
            $this->db->insert(
                "INSERT INTO orders (user_id, order_number, total_amount, status, payment_method, payment_status, shipping_address, shipping_city, shipping_state, shipping_pincode) 
                 VALUES (?, ?, ?, 'pending', ?, 'pending', ?, ?, ?, ?)",
                [$userId, $orderNumber, $total, $paymentMethod, $address, $city, $state, $pincode]
            );
            $orderId = (int)$this->db->pdo->lastInsertId();

            // 2. Create Order Items
            foreach ($cartItems as $item) {
                $price = $item['product']['sale_price'] && $item['product']['sale_price'] < $item['product']['base_price'] ? $item['product']['sale_price'] : $item['product']['base_price'];
                $this->db->insert(
                    "INSERT INTO order_items (order_id, product_id, product_name, quantity, price, total) 
                     VALUES (?, ?, ?, ?, ?, ?)",
                    [$orderId, $item['product']['id'], $item['product']['name'], $item['quantity'], $price, $item['line_total']]
                );
            }

            $this->db->pdo->commit();

            // Clear Cart
            unset($_SESSION['cart']);

            // Redirect based on payment method
            if ($paymentMethod === 'cod') {
                $this->redirect("/checkout/success/$orderNumber");
            } else {
                // Here we would integrate Razorpay
                // $this->redirect("/payment/razorpay/$orderNumber");
                $this->redirect("/checkout/success/$orderNumber");
            }

        } catch (\Exception $e) {
            $this->db->pdo->rollBack();
            $this->flash('error', 'There was an error processing your order. Please try again.');
            $this->redirect('/checkout');
        }
    }

    public function success(string $orderNumber): void
    {
        $userId = $_SESSION['user_id'];
        
        $order = $this->db->fetchOne("SELECT * FROM orders WHERE order_number = ? AND user_id = ?", [$orderNumber, $userId]);
        
        if (!$order) {
            $this->redirect('/');
        }

        $pageTitle = 'Order Successful';
        $this->render('customer/checkout/success', compact('pageTitle', 'order'));
    }

    /**
     * Helper to get full cart details
     */
    private function getCartDetails(array $cart): array
    {
        $cartItems = [];
        $productIds = [];
        foreach ($cart as $item) {
            $productIds[] = $item['product_id'];
        }
        $productIds = array_unique($productIds);
        
        if (empty($productIds)) return [];

        $placeholders = implode(',', array_fill(0, count($productIds), '?'));
        
        $products = $this->db->fetchAll(
            "SELECT id, name, slug, base_price, sale_price FROM products WHERE id IN ($placeholders) AND status = 'active'",
            $productIds
        );

        $productsById = [];
        foreach ($products as $p) {
            $productsById[$p['id']] = $p;
        }

        foreach ($cart as $cartKey => $itemData) {
            $productId = $itemData['product_id'];
            if (isset($productsById[$productId])) {
                $product = $productsById[$productId];
                $quantity = (int)$itemData['quantity'];
                $price = $product['sale_price'] && $product['sale_price'] < $product['base_price'] ? $product['sale_price'] : $product['base_price'];
                $cartItems[$cartKey] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'color' => $itemData['color'] ?? '',
                    'size' => $itemData['size'] ?? '',
                    'line_total' => $price * $quantity
                ];
            }
        }

        return $cartItems;
    }
}
