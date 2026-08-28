<?php
/**
 * Admin Layout - Sidebar partial
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
function isActive($prefix, $path) {
    if ($prefix === '/admin' && $path === '/admin') return 'admin-nav-link--active';
    if ($prefix !== '/admin' && str_starts_with($path, $prefix)) return 'admin-nav-link--active';
    return '';
}
?>

<aside class="admin-sidebar" id="admin-sidebar">
    <div class="admin-sidebar__header">
        <a href="/admin" class="admin-sidebar__logo">Aadeo <span>Admin</span></a>
    </div>
    <nav class="admin-sidebar__nav">
        <div class="admin-nav-group">
            <div class="admin-nav-group__title">Overview</div>
            <a href="/admin" class="admin-nav-link <?= isActive('/admin', $path) ?>">Dashboard</a>
            <a href="/admin/orders" class="admin-nav-link <?= isActive('/admin/orders', $path) ?>">Orders</a>
            <a href="/admin/returns" class="admin-nav-link <?= isActive('/admin/returns', $path) ?>">Returns</a>
            <a href="/admin/customers" class="admin-nav-link <?= isActive('/admin/customers', $path) ?>">Customers</a>
            <a href="/admin/reports" class="admin-nav-link <?= isActive('/admin/reports', $path) ?>">Reports</a>
        </div>
        <div class="admin-nav-group">
            <div class="admin-nav-group__title">Catalog</div>
            <a href="/admin/products" class="admin-nav-link <?= isActive('/admin/products', $path) ?>">Products</a>
            <a href="/admin/inventory" class="admin-nav-link <?= isActive('/admin/inventory', $path) ?>">Inventory</a>
            <a href="/admin/categories" class="admin-nav-link <?= isActive('/admin/categories', $path) ?>">Categories</a>
            <a href="/admin/brands" class="admin-nav-link <?= isActive('/admin/brands', $path) ?>">Brands</a>
        </div>
        <div class="admin-nav-group">
            <div class="admin-nav-group__title">Marketing</div>
            <a href="/admin/coupons" class="admin-nav-link <?= isActive('/admin/coupons', $path) ?>">Coupons</a>
            <a href="/admin/reviews" class="admin-nav-link <?= isActive('/admin/reviews', $path) ?>">Reviews</a>
            <a href="/admin/current-offers" class="admin-nav-link <?= isActive('/admin/current-offers', $path) ?>">Current Offers</a>
            <a href="/admin/new-arrivals" class="admin-nav-link <?= isActive('/admin/new-arrivals', $path) ?>">New Arrivals</a>
        </div>
        <div class="admin-nav-group">
            <div class="admin-nav-group__title">Content</div>
            <a href="/admin/sliders" class="admin-nav-link <?= isActive('/admin/sliders', $path) ?>">Hero Sliders</a>
            <a href="/admin/collections" class="admin-nav-link <?= isActive('/admin/collections', $path) ?>">Best Collections</a>
            <a href="/admin/testimonials" class="admin-nav-link <?= isActive('/admin/testimonials', $path) ?>">Testimonials</a>
            <a href="/admin/homepage-settings" class="admin-nav-link <?= isActive('/admin/homepage-settings', $path) ?>">Home Sections</a>
        </div>
        <div class="admin-nav-group">
            <div class="admin-nav-group__title">System</div>
            <a href="/admin/settings" class="admin-nav-link <?= isActive('/admin/settings', $path) ?>">Site Settings</a>
            <a href="/admin/staff" class="admin-nav-link <?= isActive('/admin/staff', $path) ?>">Staff Users</a>
        </div>
    </nav>
    <div class="admin-sidebar__footer">
        <form action="/logout" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <button type="submit" class="admin-nav-link" style="width:100%;background:none;border:none;cursor:pointer;padding-left:0;">Sign Out</button>
        </form>
    </div>
</aside>