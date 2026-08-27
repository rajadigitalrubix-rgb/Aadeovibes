<?php
declare(strict_types=1);

/**
 * Customer-facing routes
 *
 * @var \AadeoVibes\App\Core\Router $router
 */

use AadeoVibes\App\Controllers\Customer\HomeController;
use AadeoVibes\App\Controllers\Customer\ProductController;
use AadeoVibes\App\Controllers\Customer\CategoryController;
use AadeoVibes\App\Controllers\Customer\SearchController;
use AadeoVibes\App\Controllers\Customer\CartController;
use AadeoVibes\App\Controllers\Customer\CheckoutController;
use AadeoVibes\App\Controllers\Customer\OrderController;
use AadeoVibes\App\Controllers\Customer\WishlistController;
use AadeoVibes\App\Controllers\Customer\AccountController;
use AadeoVibes\App\Controllers\Customer\AuthController;
use AadeoVibes\App\Controllers\Customer\ReviewController;

// ──────────────────────────────────────────
// Homepage
// ──────────────────────────────────────────
$router->get('/', HomeController::class . '@index');

// ──────────────────────────────────────────
// Authentication
// ──────────────────────────────────────────
$router->get('/login',           AuthController::class . '@showLogin');
$router->post('/login',          AuthController::class . '@login');
$router->get('/register',        AuthController::class . '@showRegister');
$router->post('/register',       AuthController::class . '@register');
$router->post('/logout',         AuthController::class . '@logout');
$router->get('/forgot-password', AuthController::class . '@showForgotPassword');
$router->post('/forgot-password', AuthController::class . '@sendResetLink');
$router->get('/reset-password/{token}',  AuthController::class . '@showResetPassword');
$router->post('/reset-password/{token}', AuthController::class . '@resetPassword');

// ──────────────────────────────────────────
// Products
// ──────────────────────────────────────────
$router->get('/products',            ProductController::class . '@index');
$router->get('/products/{slug}',     ProductController::class . '@show');

// ──────────────────────────────────────────
// Categories
// ──────────────────────────────────────────
$router->get('/category/{slug}',       CategoryController::class . '@show');
$router->get('/category/{slug}/{sub}', CategoryController::class . '@showSub');

// ──────────────────────────────────────────
// Search
// ──────────────────────────────────────────
$router->get('/search',          SearchController::class . '@index');
$router->get('/api/search',      SearchController::class . '@apiSearch');
$router->get('/api/search/suggest', SearchController::class . '@suggest');

// ──────────────────────────────────────────
// Cart
// ──────────────────────────────────────────
$router->get('/cart',             CartController::class . '@index');
$router->post('/api/cart/add',    CartController::class . '@add');
$router->put('/api/cart/update',  CartController::class . '@update');
$router->delete('/api/cart/remove', CartController::class . '@remove');
$router->post('/api/cart/coupon', CartController::class . '@applyCoupon');

// ──────────────────────────────────────────
// Wishlist
// ──────────────────────────────────────────
$router->post('/api/wishlist/toggle', WishlistController::class . '@toggle');
$router->get('/wishlist',             WishlistController::class . '@index');

// ──────────────────────────────────────────
// Checkout
// ──────────────────────────────────────────
$router->get('/checkout',         CheckoutController::class . '@index');
$router->post('/checkout',        CheckoutController::class . '@process');
$router->get('/checkout/success/{order}', CheckoutController::class . '@success');

// ──────────────────────────────────────────
// Orders (customer)
// ──────────────────────────────────────────
$router->get('/account/orders',              OrderController::class . '@index');
$router->get('/account/orders/{id}',         OrderController::class . '@show');
$router->post('/account/orders/{id}/cancel', OrderController::class . '@cancel');
$router->post('/account/orders/{id}/return', OrderController::class . '@returnRequest');

// ──────────────────────────────────────────
// Account
// ──────────────────────────────────────────
$router->get('/account',                 AccountController::class . '@dashboard');
$router->get('/account/profile',         AccountController::class . '@profile');
$router->post('/account/profile',        AccountController::class . '@updateProfile');
$router->get('/account/addresses',       AccountController::class . '@addresses');
$router->post('/account/addresses',      AccountController::class . '@addAddress');
$router->delete('/account/addresses/{id}', AccountController::class . '@deleteAddress');
$router->get('/account/notifications',   AccountController::class . '@notifications');
$router->post('/api/notifications/read', AccountController::class . '@markNotificationsRead');

// ──────────────────────────────────────────
// Reviews
// ──────────────────────────────────────────
$router->post('/api/products/{id}/reviews', ReviewController::class . '@store');

// ──────────────────────────────────────────
// Payment Webhooks
// ──────────────────────────────────────────
// NOTE: Webhooks bypass CSRF protection but must verify gateway signatures
// $router->post('/webhooks/razorpay', PaymentController::class . '@razorpayWebhook');
