<?php
/**
 * Admin Categories Index View
 */
require VIEWS_PATH . '/admin/layouts/header.php';
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Categories</h1>
        <p class="admin-page-subtitle">Manage product categories and subcategories.</p>
    </div>
    <div>
        <a href="/admin/categories/create" class="btn btn--primary">Add Category</a>
    </div>
</div>

<div class="admin-table-card">
    <?php if (empty($categories)): ?>
        <div class="empty-state" style="padding: var(--space-8);">
            <div class="empty-state__icon">📁</div>
            <div class="empty-state__title">No categories found</div>
            <p class="empty-state__description">Get started by creating your first category.</p>
            <a href="/admin/categories/create" class="btn btn--primary" style="margin-top: var(--space-4);">Add Category</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Parent</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td style="font-weight: 500;">
                                <?= $cat['parent_id'] ? '— ' : '' ?><?= htmlspecialchars($cat['name']) ?>
                            </td>
                            <td style="color: var(--color-gray-500);"><?= htmlspecialchars($cat['slug']) ?></td>
                            <td>
                                <?= $cat['parent_name'] ? htmlspecialchars($cat['parent_name']) : '<span style="color:var(--color-gray-400)">None (Top Level)</span>' ?>
                            </td>
                            <td><?= $cat['product_count'] ?></td>
                            <td>
                                <?php if ($cat['is_active']): ?>
                                    <span class="status-badge status-badge--success">Active</span>
                                <?php else: ?>
                                    <span class="status-badge status-badge--neutral">Hidden</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: var(--space-2); justify-content: flex-end;">
                                    <a href="/admin/categories/<?= $cat['id'] ?>/edit" class="btn btn--ghost btn--sm">Edit</a>
                                    <form action="/admin/categories/<?= $cat['id'] ?>/delete" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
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
