<?php
declare(strict_types=1);

/**
 * Admin routes
 *
 * @var \AadeoVibes\App\Core\Router $router
 */

use AadeoVibes\App\Controllers\Admin\DashboardController;
use AadeoVibes\App\Controllers\Admin\ProductController;
use AadeoVibes\App\Controllers\Admin\CategoryController;
use AadeoVibes\App\Controllers\Admin\BrandController;
use AadeoVibes\App\Controllers\Admin\OrderController;
use AadeoVibes\App\Controllers\Admin\CustomerController;
use AadeoVibes\App\Controllers\Admin\InventoryController;
use AadeoVibes\App\Controllers\Admin\CouponController;
use AadeoVibes\App\Controllers\Admin\ReviewController;
use AadeoVibes\App\Controllers\Admin\ReturnController;
use AadeoVibes\App\Controllers\Admin\ShippingController;
use AadeoVibes\App\Controllers\Admin\ReportController;
use AadeoVibes\App\Controllers\Admin\SettingsController;
use AadeoVibes\App\Controllers\Admin\StaffController;
use AadeoVibes\App\Controllers\Admin\AdminAuthController;
use AadeoVibes\App\Controllers\Admin\HomepageSettingsController;
use AadeoVibes\App\Controllers\Admin\SliderController;
use AadeoVibes\App\Controllers\Admin\CollectionController;
use AadeoVibes\App\Controllers\Admin\CurrentOfferController;
use AadeoVibes\App\Controllers\Admin\TestimonialController;
use AadeoVibes\App\Controllers\Admin\NewArrivalController;
// ──────────────────────────────────────────
// Admin Auth
// ──────────────────────────────────────────
$router->get('/admin/login',             AdminAuthController::class . '@showLogin');
$router->post('/admin/login',            AdminAuthController::class . '@login');
$router->post('/admin/logout',           AdminAuthController::class . '@logout');
$router->get('/admin/forgot-password',   AdminAuthController::class . '@showForgotPassword');
$router->post('/admin/forgot-password',  AdminAuthController::class . '@sendResetLink');
$router->get('/admin/reset-password/{token}',  AdminAuthController::class . '@showResetPassword');
$router->post('/admin/reset-password/{token}', AdminAuthController::class . '@resetPassword');

// ──────────────────────────────────────────
// Admin Dashboard
// ──────────────────────────────────────────
$router->get('/admin',           DashboardController::class . '@index');
$router->get('/admin/dashboard', DashboardController::class . '@index');
$router->get('/admin/api/dashboard/stats', DashboardController::class . '@stats');

// ──────────────────────────────────────────
// Admin Products
// ──────────────────────────────────────────
$router->get('/admin/products',               ProductController::class . '@index');
$router->get('/admin/products/create',        ProductController::class . '@create');
$router->post('/admin/products/create',       ProductController::class . '@store');
$router->get('/admin/products/{id}/edit',     ProductController::class . '@edit');
$router->post('/admin/products/{id}/edit',    ProductController::class . '@update');
$router->post('/admin/products/{id}/delete',  ProductController::class . '@delete');
$router->post('/admin/products/{id}/status',  ProductController::class . '@updateStatus');
$router->post('/admin/products/{id}/images',  ProductController::class . '@uploadImages');
$router->post('/admin/products/bulk',         ProductController::class . '@bulk');

// ──────────────────────────────────────────
// Admin Categories
// ──────────────────────────────────────────
$router->get('/admin/categories',              CategoryController::class . '@index');
$router->get('/admin/categories/create',       CategoryController::class . '@create');
$router->post('/admin/categories/create',      CategoryController::class . '@store');
$router->get('/admin/categories/{id}/edit',    CategoryController::class . '@edit');
$router->post('/admin/categories/{id}/edit',   CategoryController::class . '@update');
$router->post('/admin/categories/{id}/delete', CategoryController::class . '@delete');

// ──────────────────────────────────────────
// Admin Brands
// ──────────────────────────────────────────
$router->get('/admin/brands',              BrandController::class . '@index');
$router->get('/admin/brands/create',       BrandController::class . '@create');
$router->post('/admin/brands/create',      BrandController::class . '@store');
$router->get('/admin/brands/{id}/edit',    BrandController::class . '@edit');
$router->post('/admin/brands/{id}/edit',   BrandController::class . '@update');
$router->post('/admin/brands/{id}/delete', BrandController::class . '@delete');

// ──────────────────────────────────────────
// Admin Orders
// ──────────────────────────────────────────
$router->get('/admin/orders',                  OrderController::class . '@index');
$router->get('/admin/orders/{id}',             OrderController::class . '@show');
$router->post('/admin/orders/{id}/status',     OrderController::class . '@updateStatus');
$router->post('/admin/orders/{id}/shipment',   OrderController::class . '@updateShipment');

// ──────────────────────────────────────────
// Admin Customers
// ──────────────────────────────────────────
$router->get('/admin/customers',         CustomerController::class . '@index');
$router->get('/admin/customers/{id}',    CustomerController::class . '@show');
$router->post('/admin/customers/{id}/status', CustomerController::class . '@updateStatus');

// ──────────────────────────────────────────
// Admin Inventory
// ──────────────────────────────────────────
$router->get('/admin/inventory',              InventoryController::class . '@index');
$router->post('/admin/api/inventory/adjust',  InventoryController::class . '@adjust');
$router->get('/admin/inventory/low-stock',    InventoryController::class . '@lowStock');
$router->get('/admin/inventory/transactions/{variantId}', InventoryController::class . '@transactions');

// ──────────────────────────────────────────
// Admin Coupons
// ──────────────────────────────────────────
$router->get('/admin/coupons',             CouponController::class . '@index');
$router->get('/admin/coupons/create',      CouponController::class . '@create');
$router->post('/admin/coupons',            CouponController::class . '@store');
$router->post('/admin/coupons/{id}/edit',  CouponController::class . '@update');
$router->post('/admin/coupons/{id}/delete', CouponController::class . '@delete');

// ──────────────────────────────────────────
// Admin Reviews
// ──────────────────────────────────────────
$router->get('/admin/reviews',              ReviewController::class . '@index');
$router->post('/admin/reviews/{id}/approve', ReviewController::class . '@approve');
$router->post('/admin/reviews/{id}/reject',  ReviewController::class . '@reject');

// ──────────────────────────────────────────
// Admin Returns
// ──────────────────────────────────────────
$router->get('/admin/returns',               ReturnController::class . '@index');
$router->get('/admin/returns/{id}',          ReturnController::class . '@show');
$router->post('/admin/returns/{id}/status',  ReturnController::class . '@updateStatus');

// ──────────────────────────────────────────
// Admin Shipping
// ──────────────────────────────────────────
$router->get('/admin/shipping',            ShippingController::class . '@index');
$router->post('/admin/shipping',           ShippingController::class . '@store');
$router->post('/admin/shipping/{id}/edit', ShippingController::class . '@update');

// ──────────────────────────────────────────
// Admin Reports
// ──────────────────────────────────────────
$router->get('/admin/reports',              ReportController::class . '@index');
$router->get('/admin/api/reports/revenue',  ReportController::class . '@revenue');
$router->get('/admin/api/reports/orders',   ReportController::class . '@orders');
$router->get('/admin/api/reports/products', ReportController::class . '@topProducts');
$router->get('/admin/reports/export',       ReportController::class . '@export');

// ──────────────────────────────────────────
// Admin Settings
// ──────────────────────────────────────────
$router->get('/admin/settings',        SettingsController::class . '@index');
$router->post('/admin/settings',       SettingsController::class . '@update');

$router->get('/admin/homepage-settings', HomepageSettingsController::class . '@index');
$router->post('/admin/homepage-settings', HomepageSettingsController::class . '@update');

// ──────────────────────────────────────────
// Admin Staff / Roles
// ──────────────────────────────────────────
$router->get('/admin/staff',             StaffController::class . '@index');
$router->post('/admin/staff',            StaffController::class . '@store');
$router->post('/admin/staff/{id}/edit',  StaffController::class . '@update');
$router->post('/admin/staff/{id}/delete', StaffController::class . '@delete');
$router->get('/admin/roles',             StaffController::class . '@roles');
$router->post('/admin/roles/{id}/permissions', StaffController::class . '@updatePermissions');

// ──────────────────────────────────────────
// Admin Sliders
// ──────────────────────────────────────────
$router->get('/admin/sliders',             SliderController::class . '@index');
$router->get('/admin/sliders/create',      SliderController::class . '@create');
$router->post('/admin/sliders/store',      SliderController::class . '@store');
$router->get('/admin/sliders/edit/{id}',   SliderController::class . '@edit');
$router->post('/admin/sliders/update/{id}',SliderController::class . '@update');
$router->post('/admin/sliders/delete/{id}',SliderController::class . '@delete');

// ──────────────────────────────────────────
// Admin Testimonials
// ──────────────────────────────────────────
$router->get('/admin/testimonials',             TestimonialController::class . '@index');
$router->get('/admin/testimonials/create',      TestimonialController::class . '@create');
$router->post('/admin/testimonials/store',      TestimonialController::class . '@store');
$router->get('/admin/testimonials/edit/{id}',   TestimonialController::class . '@edit');
$router->post('/admin/testimonials/update/{id}',TestimonialController::class . '@update');
$router->post('/admin/testimonials/delete/{id}',TestimonialController::class . '@delete');

// ──────────────────────────────────────────
// Admin Collections (Best Collection Section)
// ──────────────────────────────────────────
$router->get('/admin/collections',                   CollectionController::class . '@index');
$router->get('/admin/collections/create',            CollectionController::class . '@create');
$router->post('/admin/collections/store',            CollectionController::class . '@store');
$router->get('/admin/collections/{id}/edit',         CollectionController::class . '@edit');
$router->post('/admin/collections/{id}/update',      CollectionController::class . '@update');
$router->post('/admin/collections/{id}/delete',      CollectionController::class . '@delete');

// ──────────────────────────────────────────
// Admin Current Offers
// ──────────────────────────────────────────
$router->get('/admin/current-offers',                CurrentOfferController::class . '@index');
$router->get('/admin/current-offers/create',         CurrentOfferController::class . '@create');
$router->post('/admin/current-offers/store',         CurrentOfferController::class . '@store');
$router->get('/admin/current-offers/{id}/edit',      CurrentOfferController::class . '@edit');
$router->post('/admin/current-offers/{id}/update',   CurrentOfferController::class . '@update');
$router->post('/admin/current-offers/{id}/delete',   CurrentOfferController::class . '@delete');

// ──────────────────────────────────────────
// Admin New Arrivals
// ──────────────────────────────────────────
$router->get('/admin/new-arrivals',                  NewArrivalController::class . '@index');
$router->post('/admin/new-arrivals/store',           NewArrivalController::class . '@store');
