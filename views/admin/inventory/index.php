<?php
/**
 * Admin Inventory List View
 */
require VIEWS_PATH . '/admin/layouts/header.php';
require VIEWS_PATH . '/admin/layouts/sidebar.php';
?>

<main class="admin-main">
    <header class="admin-topbar">
        <div class="admin-topbar__search">
            <!-- Search placeholder -->
        </div>
        <div class="admin-topbar__actions">
            <span>Admin</span>
        </div>
    </header>

    <div class="admin-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6);">
            <h1 style="font-size: var(--text-2xl); font-family: var(--font-heading);">Inventory</h1>
        </div>

        <?php if (!empty($flash['success'])): ?>
            <div class="alert alert--success" style="margin-bottom: var(--space-6);">
                <?= htmlspecialchars($flash['success']) ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($flash['error'])): ?>
            <div class="alert alert--error" style="margin-bottom: var(--space-6);">
                <?= htmlspecialchars($flash['error']) ?>
            </div>
        <?php endif; ?>

        <div class="admin-table-card">
            <form action="/admin/inventory/update" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Status</th>
                                <th>Stock Level</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td style="font-weight: 500;">
                                        <?= htmlspecialchars($product['name']) ?>
                                    </td>
                                    <td style="font-family: monospace;">
                                        <?= htmlspecialchars($product['sku']) ?>
                                    </td>
                                    <td>
                                        <?php if ($product['status'] === 'active'): ?>
                                            <span class="status-badge status-badge--success">Active</span>
                                        <?php else: ?>
                                            <span class="status-badge status-badge--warning">Draft</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="display: flex; align-items: center; gap: var(--space-2);">
                                        <input type="number" name="stock[<?= $product['id'] ?>]" value="<?= (int)$product['stock_quantity'] ?>" class="form-input" style="width: 100px; padding: var(--space-1) var(--space-2);" min="0">
                                        <?php if ((int)$product['stock_quantity'] <= 5): ?>
                                            <span style="color: var(--color-error); font-size: var(--text-sm); font-weight: bold;">Low Stock!</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($products)): ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: var(--space-8); color: var(--color-gray-500);">
                                        No products found in inventory.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div style="padding: var(--space-4); border-top: 1px solid var(--color-gray-200); display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn btn--primary">Update All Stock Levels</button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
