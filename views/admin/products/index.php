<?php
/**
 * Admin Products Index View
 */
require VIEWS_PATH . '/admin/layouts/header.php';
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Products</h1>
        <p class="admin-page-subtitle">Manage your inventory, prices, and catalog.</p>
    </div>
    <div>
        <a href="/admin/products/create" class="btn btn--primary">Add Product</a>
    </div>
</div>

<div class="admin-table-card">
    <?php if (empty($products)): ?>
        <div class="empty-state" style="padding: var(--space-8);">
            <div class="empty-state__icon">📦</div>
            <div class="empty-state__title">No products found</div>
            <p class="empty-state__description">Get started by adding your first product to the catalog.</p>
            <a href="/admin/products/create" class="btn btn--primary" style="margin-top: var(--space-4);">Add Product</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: var(--space-3);">
                                    <div style="width: 40px; height: 40px; background: var(--color-gray-200); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 10px; color: var(--color-gray-500);">
                                        IMG
                                    </div>
                                    <div style="font-weight: 500;">
                                        <?= htmlspecialchars($prod['name']) ?>
                                    </div>
                                </div>
                            </td>
                            <td style="color: var(--color-gray-500);"><?= htmlspecialchars($prod['sku']) ?></td>
                            <td><?= $prod['category_name'] ? htmlspecialchars($prod['category_name']) : '—' ?></td>
                            <td>
                                <div>₹<?= number_format((float)$prod['base_price'], 2) ?></div>
                                <?php if ($prod['sale_price']): ?>
                                    <div style="font-size: var(--text-xs); color: var(--color-gray-400); text-decoration: line-through;">
                                        ₹<?= number_format((float)$prod['sale_price'], 2) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($prod['status'] === 'published'): ?>
                                    <span class="status-badge status-badge--success">Active</span>
                                <?php else: ?>
                                    <span class="status-badge status-badge--neutral">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: var(--space-2); justify-content: flex-end;">
                                    <a href="/admin/products/<?= $prod['id'] ?>/edit" class="btn btn--ghost btn--sm">Edit</a>
                                    <form action="/admin/products/<?= $prod['id'] ?>/delete" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                        <button type="submit" class="btn btn--ghost btn--sm" style="color: var(--color-error);">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
