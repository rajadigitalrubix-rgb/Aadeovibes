<?php
/**
 * Admin Current Offers — Index
 */
require VIEWS_PATH . '/admin/layouts/header.php';
?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--space-6);">
    <div>
        <h1 style="font-size:var(--text-2xl);font-family:var(--font-heading);margin-bottom:4px;">Current Offers</h1>
        <p style="color:var(--color-gray-500);font-size:0.875rem;">Manage the 4 offer cards shown on the homepage "Current Offers" section.</p>
    </div>
    <a href="/admin/current-offers/create" class="btn btn--primary">+ Add Offer</a>
</div>

<?php if (!empty($flash['success'])): ?>
    <div class="alert alert--success" style="margin-bottom:var(--space-4);"><?= htmlspecialchars($flash['success']) ?></div>
<?php endif; ?>

<div style="background:#fff3cd;border:1px solid #f0d080;border-radius:8px;padding:1rem;margin-bottom:1.5rem;font-size:0.9rem;">
    💡 Only the first <strong>4 active offers</strong> (sorted by Sort Order) are shown on the homepage. Upload an image or link to a category/product.
</div>

<div class="admin-table-card">
    <?php if (empty($offers)): ?>
        <div style="padding:3rem;text-align:center;color:var(--color-gray-500);">
            <div style="font-size:3rem;margin-bottom:1rem;">🏷️</div>
            <p>No offers yet. <a href="/admin/current-offers/create" style="color:var(--color-primary);">Add your first offer →</a></p>
        </div>
    <?php else: ?>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Discount</th>
                <th>Category</th>
                <th>Link</th>
                <th>Sort</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($offers as $o): ?>
            <tr>
                <td>
                    <?php if ($o['image']): ?>
                        <img src="<?= htmlspecialchars($o['image']) ?>" style="width:60px;height:60px;object-fit:cover;border-radius:6px;">
                    <?php else: ?>
                        <div style="width:60px;height:60px;background:#f3f4f6;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#9ca3af;">🖼️</div>
                    <?php endif; ?>
                </td>
                <td><strong><?= htmlspecialchars($o['title']) ?></strong></td>
                <td><span style="background:#fef9c3;color:#92400e;padding:2px 8px;border-radius:4px;font-size:0.8rem;font-weight:700;"><?= htmlspecialchars($o['discount_text']) ?></span></td>
                <td><?= htmlspecialchars($o['category_name'] ?? '—') ?></td>
                <td style="font-size:0.8rem;max-width:120px;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($o['link'] ?: '—') ?></td>
                <td><?= (int)$o['sort_order'] ?></td>
                <td>
                    <?php if ($o['is_active']): ?>
                        <span style="color:#16a34a;font-weight:600;">● Active</span>
                    <?php else: ?>
                        <span style="color:#6b7280;">○ Inactive</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="/admin/current-offers/<?= $o['id'] ?>/edit" class="btn btn--ghost" style="font-size:0.8rem;padding:0.3rem 0.75rem;">Edit</a>
                    <form method="POST" action="/admin/current-offers/<?= $o['id'] ?>/delete" style="display:inline;" onsubmit="return confirm('Delete this offer?')">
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
