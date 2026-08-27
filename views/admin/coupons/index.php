<?php
/**
 * Admin Coupons List View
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
            <h1 style="font-size: var(--text-2xl); font-family: var(--font-heading);">Coupons</h1>
            <a href="/admin/coupons/create" class="btn btn--primary">Add New Coupon</a>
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
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Min. Amount</th>
                            <th>Expires</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($coupons as $coupon): ?>
                            <tr>
                                <td style="font-weight: 500; font-family: monospace; font-size: var(--text-lg);">
                                    <?= htmlspecialchars($coupon['code']) ?>
                                </td>
                                <td><?= htmlspecialchars(ucfirst($coupon['type'])) ?></td>
                                <td>
                                    <?= $coupon['type'] === 'fixed' ? '₹' : '' ?><?= number_format((float)$coupon['value'], 2) ?><?= $coupon['type'] === 'percentage' ? '%' : '' ?>
                                </td>
                                <td>₹<?= number_format((float)$coupon['min_amount'], 2) ?></td>
                                <td><?= $coupon['expires_at'] ? date('M j, Y', strtotime($coupon['expires_at'])) : 'Never' ?></td>
                                <td>
                                    <?php if ($coupon['is_active']): ?>
                                        <span class="status-badge status-badge--success">Active</span>
                                    <?php else: ?>
                                        <span class="status-badge status-badge--error">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form action="/admin/coupons/<?= $coupon['id'] ?>/delete" method="POST" onsubmit="return confirm('Are you sure you want to delete this coupon?');" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                        <button type="submit" class="btn btn--sm btn--outline" style="color: var(--color-error); border-color: var(--color-error);">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($coupons)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: var(--space-8); color: var(--color-gray-500);">
                                    No coupons found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
