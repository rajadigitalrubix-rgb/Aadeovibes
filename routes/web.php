<?php
declare(strict_types=1);

/**
 * Customer-facing routes
 *
 * @var \AadeoVibes\App\Core\Router $router
 */

use AadeoVibes\App\Controllers\Customer\HomeController;
use AadeoVibes\App\Controllers\Customer\ShopController;
use AadeoVibes\App\Controllers\Customer\CartController;
use AadeoVibes\App\Controllers\Customer\AccountController;
use AadeoVibes\App\Controllers\Customer\ReviewController;
use AadeoVibes\App\Controllers\Customer\NewsletterController;
use AadeoVibes\App\Controllers\Customer\SitemapController;
use AadeoVibes\App\Controllers\Customer\AuthController;
use AadeoVibes\App\Controllers\Customer\WishlistController;
use AadeoVibes\App\Controllers\Customer\CheckoutController;
use AadeoVibes\App\Controllers\Customer\OrderController;
use AadeoVibes\App\Controllers\Customer\PageController;
// Add other controllers as needed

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
// Shop / Catalog
// ──────────────────────────────────────────
$router->get('/shop',                ShopController::class . '@index');
$router->get('/product/{slug}',      ShopController::class . '@show');
$router->post('/product/{id}/review', ReviewController::class . '@store');
$router->get('/category/{slug}',     ShopController::class . '@category');
$router->get('/collection/{slug}',   ShopController::class . '@collection');
$router->get('/offer/{id}',          ShopController::class . '@offer');
$router->get('/new-arrivals',        ShopController::class . '@newArrivals');
$router->get('/search',              HomeController::class . '@search');

$router->post('/newsletter/subscribe', NewsletterController::class . '@subscribe');
$router->get('/sitemap.xml',         SitemapController::class . '@index');

// ──────────────────────────────────────────
// Static Pages
// ──────────────────────────────────────────
$router->get('/track-order',         PageController::class . '@trackOrder');
$router->get('/returns',             PageController::class . '@returns');
$router->get('/size-guide',          PageController::class . '@sizeGuide');
$router->get('/faq',                 PageController::class . '@faq');
$router->get('/contact',             PageController::class . '@contact');
$router->get('/shipping',            PageController::class . '@shipping');
$router->get('/privacy-policy',      PageController::class . '@privacy');
$router->get('/terms',               PageController::class . '@terms');

// ──────────────────────────────────────────
// Cart
// ──────────────────────────────────────────
$router->get('/cart',                CartController::class . '@index');
$router->post('/cart/add',           CartController::class . '@add');
$router->post('/cart/update',        CartController::class . '@update');
$router->get('/cart/remove/{cartKey}', CartController::class . '@remove');
$router->post('/cart/coupon',        CartController::class . '@applyCoupon');

// ──────────────────────────────────────────
// Wishlist
// ──────────────────────────────────────────
$router->get('/wishlist',            WishlistController::class . '@index');
$router->post('/wishlist/add',       WishlistController::class . '@add');
$router->post('/wishlist/remove',    WishlistController::class . '@remove');

// ──────────────────────────────────────────
// Checkout
// ──────────────────────────────────────────
$router->get('/checkout',            CheckoutController::class . '@index');
$router->post('/checkout',           CheckoutController::class . '@process');
$router->post('/checkout/verify',    CheckoutController::class . '@verifyPayment');
$router->get('/checkout/success/{order}', CheckoutController::class . '@success');

// ──────────────────────────────────────────
// Account
// ──────────────────────────────────────────
$router->get('/account',             AccountController::class . '@index');
$router->get('/account/orders',              OrderController::class . '@index');
$router->get('/account/orders/{id}',         OrderController::class . '@show');
$router->post('/account/orders/{id}/cancel', OrderController::class . '@cancel');

$router->get('/account/profile',     AccountController::class . '@profile');
$router->post('/account/profile',    AccountController::class . '@updateProfile');

use AadeoVibes\App\Controllers\Customer\AddressController;
$router->get('/account/addresses',             AddressController::class . '@index');
$router->get('/account/addresses/add',         AddressController::class . '@create');
$router->post('/account/addresses/store',      AddressController::class . '@store');
$router->get('/account/addresses/edit/{id}',   AddressController::class . '@edit');
$router->post('/account/addresses/update/{id}',AddressController::class . '@update');
$router->post('/account/addresses/delete/{id}',AddressController::class . '@destroy');
$router->post('/account/addresses/default/{id}',AddressController::class . '@makeDefault');
