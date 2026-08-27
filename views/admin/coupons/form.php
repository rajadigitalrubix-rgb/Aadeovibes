<?php
/**
 * Admin Coupon Form View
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
        <div style="margin-bottom: var(--space-4);">
            <a href="/admin/coupons" style="color: var(--color-gray-600); text-decoration: none;">&larr; Back to Coupons</a>
        </div>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6);">
            <h1 style="font-size: var(--text-2xl); font-family: var(--font-heading);">Create Coupon</h1>
        </div>

        <?php if (!empty($flash['error'])): ?>
            <div class="alert alert--error" style="margin-bottom: var(--space-6);">
                <?= htmlspecialchars($flash['error']) ?>
            </div>
        <?php endif; ?>

        <div class="admin-table-card" style="padding: var(--space-6); max-width: 600px;">
            <form action="/admin/coupons" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                
                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="code" class="form-label">Coupon Code</label>
                    <input type="text" id="code" name="code" class="form-input" required placeholder="e.g. SUMMER50" style="text-transform: uppercase;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-4);">
                    <div class="form-group">
                        <label for="type" class="form-label">Discount Type</label>
                        <select id="type" name="type" class="form-input">
                            <option value="fixed">Fixed Amount (₹)</option>
                            <option value="percentage">Percentage (%)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="value" class="form-label">Discount Value</label>
                        <input type="number" step="0.01" id="value" name="value" class="form-input" required min="1">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-4);">
                    <label for="min_amount" class="form-label">Minimum Order Amount (₹)</label>
                    <input type="number" step="0.01" id="min_amount" name="min_amount" class="form-input" value="0">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-4);">
                    <div class="form-group">
                        <label for="starts_at" class="form-label">Start Date (Optional)</label>
                        <input type="datetime-local" id="starts_at" name="starts_at" class="form-input">
                    </div>
                    
                    <div class="form-group">
                        <label for="expires_at" class="form-label">Expiry Date (Optional)</label>
                        <input type="datetime-local" id="expires_at" name="expires_at" class="form-input">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: var(--space-6);">
                    <label for="usage_limit" class="form-label">Usage Limit (0 for unlimited)</label>
                    <input type="number" id="usage_limit" name="usage_limit" class="form-input" value="0">
                </div>

                <button type="submit" class="btn btn--primary">Create Coupon</button>
            </form>
        </div>
    </div>
</main>

<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
