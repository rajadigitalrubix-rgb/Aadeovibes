<?php
/**
 * Admin Layout — Sidebar partial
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
            <a href="/admin" class="admin-nav-link <?= isActive('/admin', $path) ?>">
                <span>📊</span> Dashboard
            </a>
            <a href="/admin/orders" class="admin-nav-link <?= isActive('/admin/orders', $path) ?>">
                <span>🛍️</span> Orders
            </a>
            <a href="/admin/returns" class="admin-nav-link <?= isActive('/admin/returns', $path) ?>">
                <span>🔄</span> Returns
            </a>
            <a href="/admin/customers" class="admin-nav-link <?= isActive('/admin/customers', $path) ?>">
                <span>👥</span> Customers
            </a>
            <a href="/admin/reports" class="admin-nav-link <?= isActive('/admin/reports', $path) ?>">
                <span>📈</span> Reports
            </a>
        </div>

        <div class="admin-nav-group">
            <div class="admin-nav-group__title">Catalog</div>
            <a href="/admin/products" class="admin-nav-link <?= isActive('/admin/products', $path) ?>">
                <span>👗</span> Products
            </a>
            <a href="/admin/inventory" class="admin-nav-link <?= isActive('/admin/inventory', $path) ?>">
                <span>📦</span> Inventory
            </a>
            <a href="/admin/categories" class="admin-nav-link <?= isActive('/admin/categories', $path) ?>">
                <span>📁</span> Categories
            </a>
            <a href="/admin/brands" class="admin-nav-link <?= isActive('/admin/brands', $path) ?>">
                <span>🏷️</span> Brands
            </a>
        </div>

        <div class="admin-nav-group">
            <div class="admin-nav-group__title">Marketing</div>
            <a href="/admin/coupons" class="admin-nav-link <?= isActive('/admin/coupons', $path) ?>">
                <span>🎟️</span> Coupons
            </a>
            <a href="/admin/reviews" class="admin-nav-link <?= isActive('/admin/reviews', $path) ?>">
                <span>⭐</span> Reviews
            </a>
        </div>

        <div class="admin-nav-group">
            <div class="admin-nav-group__title">Content</div>
            <a href="/admin/sliders" class="admin-nav-link <?= isActive('/admin/sliders', $path) ?>">
                <span>🖼� </span> Sliders
            </a>
            <a href="/admin/settings/homepage" class="admin-nav-link <?= isActive('/admin/settings/homepage', $path) ?>">
                <span>� </span> Home Sections
            </a>
        </div>

        <div class="admin-nav-group">
            <div class="admin-nav-group__title">System</div>
            <a href="/admin/settings" class="admin-nav-link <?= isActive('/admin/settings', $path) ?>">
                <span>⚙️</span> Settings
            </a>
            <a href="/admin/staff" class="admin-nav-link <?= isActive('/admin/staff', $path) ?>">
                <span>👮</span> Staff Users
            </a>
        </div>

    </nav>

    <div class="admin-sidebar__footer">
        <form action="/logout" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <button type="submit" class="admin-nav-link" style="width: 100%; background: none; border: none; cursor: pointer; padding-left: 0;">
                <span>🚪</span> Sign Out
            </button>
        </form>
    </div>
</aside>

