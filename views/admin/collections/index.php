<?php
/**
 * Admin Collections — Index
 */
require VIEWS_PATH . '/admin/layouts/header.php';
?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--space-6);">
    <div>
        <h1 style="font-size:var(--text-2xl);font-family:var(--font-heading);margin-bottom:4px;">Best Collections</h1>
        <p style="color:var(--color-gray-500);font-size:0.875rem;">Manage curated collections shown on the homepage "Best Collection" section.</p>
    </div>
    <a href="/admin/collections/create" class="btn btn--primary">+ New Collection</a>
</div>

<?php if (!empty($flash['success'])): ?>
    <div class="alert alert--success" style="margin-bottom:var(--space-4);"><?= htmlspecialchars($flash['success']) ?></div>
<?php endif; ?>
<?php if (!empty($flash['error'])): ?>
    <div class="alert alert--error" style="margin-bottom:var(--space-4);"><?= htmlspecialchars($flash['error']) ?></div>
<?php endif; ?>

<div class="admin-table-card">
    <?php if (empty($collections)): ?>
        <div style="padding:3rem;text-align:center;color:var(--color-gray-500);">
            <div style="font-size:3rem;margin-bottom:1rem;">🗂️</div>
            <p>No collections yet. <a href="/admin/collections/create" style="color:var(--color-primary);">Create your first collection →</a></p>
        </div>
    <?php else: ?>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Type</th>
                <th>Products</th>
                <th>Sort</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($collections as $c): ?>
            <tr>
                <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
                <td><span style="text-transform:capitalize;background:#f0f0f0;padding:2px 8px;border-radius:4px;font-size:0.8rem;"><?= str_replace('_', ' ', $c['type']) ?></span></td>
                <td><?= (int)$c['product_count'] ?> products</td>
                <td><?= (int)$c['sort_order'] ?></td>
                <td>
                    <?php if ($c['is_active']): ?>
                        <span style="color:#16a34a;font-weight:600;">● Active</span>
                    <?php else: ?>
                        <span style="color:#6b7280;">○ Inactive</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="/admin/collections/<?= $c['id'] ?>/edit" class="btn btn--ghost" style="font-size:0.8rem;padding:0.3rem 0.75rem;">Edit</a>
                    <form method="POST" action="/admin/collections/<?= $c['id'] ?>/delete" style="display:inline;" onsubmit="return confirm('Delete this collection?')">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <button type="submit" class="btn" style="font-size:0.8rem;padding:0.3rem 0.75rem;background:#fee2e2;color:#dc2626;border:none;cursor:pointer;">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
