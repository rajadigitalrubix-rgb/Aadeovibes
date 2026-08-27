<?php
/**
 * Admin Customers List View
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
            <h1 style="font-size: var(--text-2xl); font-family: var(--font-heading);">Customers</h1>
        </div>

        <?php if (!empty($flash['warning'])): ?>
            <div class="alert alert--warning" style="margin-bottom: var(--space-6);">
                <?= htmlspecialchars($flash['warning']) ?>
            </div>
        <?php endif; ?>

        <div class="admin-table-card">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Total Orders</th>
                            <th>Total Spent</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td style="font-weight: 500;">
                                    <?= htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']) ?>
                                </td>
                                <td><?= htmlspecialchars($customer['email']) ?></td>
                                <td><?= htmlspecialchars($customer['phone'] ?? 'N/A') ?></td>
                                <td><?= (int)$customer['total_orders'] ?></td>
                                <td>₹<?= number_format((float)$customer['total_spent'], 2) ?></td>
                                <td><?= date('M j, Y', strtotime($customer['created_at'])) ?></td>
                                <td>
                                    <form action="/admin/customers/<?= $customer['id'] ?>/block" method="POST" onsubmit="return confirm('Are you sure?');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                        <button type="submit" class="btn btn--sm btn--outline" style="color: var(--color-error); border-color: var(--color-error);">Block</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($customers)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: var(--space-8); color: var(--color-gray-500);">
                                    No customers found.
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
