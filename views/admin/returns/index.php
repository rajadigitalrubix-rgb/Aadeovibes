<?php
/**
 * Admin Returns List View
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
            <h1 style="font-size: var(--text-2xl); font-family: var(--font-heading);">Returns & Cancellations</h1>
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
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($returns as $return): ?>
                            <tr>
                                <td style="font-weight: 500;">#<?= str_pad((string)$return['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                <td>
                                    <?= htmlspecialchars($return['first_name'] . ' ' . $return['last_name']) ?><br>
                                    <span style="font-size: var(--text-sm); color: var(--color-gray-600);"><?= htmlspecialchars($return['email']) ?></span>
                                </td>
                                <td>₹<?= number_format((float)$return['total_amount'], 2) ?></td>
                                <td>
                                    <?php if ($return['status'] === 'refunded'): ?>
                                        <span class="status-badge status-badge--success">Refunded</span>
                                    <?php else: ?>
                                        <span class="status-badge status-badge--error">Cancelled</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('M j, Y H:i', strtotime($return['updated_at'])) ?></td>
                                <td>
                                    <?php if ($return['status'] === 'cancelled'): ?>
                                        <form action="/admin/returns/<?= $return['id'] ?>/process" method="POST" onsubmit="return confirm('Process refund for this order?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                            <input type="hidden" name="action" value="refund">
                                            <button type="submit" class="btn btn--sm btn--primary">Process Refund</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: var(--color-gray-500); font-size: var(--text-sm);">Completed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($returns)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: var(--space-8); color: var(--color-gray-500);">
                                    No returns or cancellations found.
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
