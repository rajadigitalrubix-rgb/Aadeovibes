<?php
/**
 * Admin Orders List View
 */
require VIEWS_PATH . '/admin/layouts/header.php';
?>


        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6);">
            <h1 style="font-size: var(--text-2xl); font-family: var(--font-heading);">Orders</h1>
        </div>

        

        <div class="admin-table-card">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td style="font-weight: 500;">
                                    <a href="/admin/orders/<?= $order['id'] ?>" style="color: var(--color-primary); text-decoration: none;">
                                        <?= htmlspecialchars($order['order_number']) ?>
                                    </a>
                                </td>
                                <td>
                                    <div><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></div>
                                    <div style="font-size: var(--text-sm); color: var(--color-gray-500);"><?= htmlspecialchars($order['email']) ?></div>
                                </td>
                                <td><?= date('M j, Y g:i A', strtotime($order['created_at'])) ?></td>
                                <td>₹<?= number_format((float)$order['total_amount'], 2) ?></td>
                                <td>
                                    <?php
                                    $statusClass = match($order['status']) {
                                        'completed'  => 'status-badge--success',
                                        'processing' => 'status-badge--info',
                                        'pending'    => 'status-badge--warning',
                                        'cancelled'  => 'status-badge--error',
                                        default      => 'status-badge--neutral'
                                    };
                                    ?>
                                    <span class="status-badge <?= $statusClass ?>">
                                        <?= htmlspecialchars($order['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/admin/orders/<?= $order['id'] ?>" class="btn btn--sm btn--outline">View</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: var(--space-8); color: var(--color-gray-500);">
                                    No orders found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
