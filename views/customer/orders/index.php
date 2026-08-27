<?php
/**
 * Customer Orders List View
 */
require VIEWS_PATH . '/customer/layouts/header.php';
?>

<div class="container" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    <div style="display: grid; grid-template-columns: 1fr; gap: var(--space-8);">
        <style>
            @media (min-width: 768px) {
                .account-layout { grid-template-columns: 250px 1fr; }
            }
        </style>
        <div class="account-layout" style="display: grid; gap: var(--space-8); align-items: start;">
            
            <!-- Sidebar -->
            <aside style="background: var(--color-gray-100); padding: var(--space-6); border-radius: var(--radius-lg);">
                <nav style="display: flex; flex-direction: column; gap: var(--space-2);">
                    <a href="/account" style="padding: var(--space-3); border-radius: var(--radius-md); color: var(--color-gray-600); text-decoration: none;">Dashboard</a>
                    <a href="/account/orders" style="padding: var(--space-3); background: var(--color-white); border-radius: var(--radius-md); font-weight: var(--weight-medium); color: var(--color-charcoal); text-decoration: none; box-shadow: var(--shadow-sm);">Orders</a>
                    <a href="/account/profile" style="padding: var(--space-3); border-radius: var(--radius-md); color: var(--color-gray-600); text-decoration: none;">Edit Profile</a>
                    <form action="/logout" method="POST" style="margin-top: var(--space-4);">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <button type="submit" style="width: 100%; text-align: left; padding: var(--space-3); background: none; border: none; color: var(--color-error); cursor: pointer; font-family: inherit; font-size: inherit;">Log Out</button>
                    </form>
                </nav>
            </aside>

            <!-- Main Content -->
            <div>
                <h1 style="font-family: var(--font-heading); font-size: var(--text-3xl); margin-bottom: var(--space-6);">My Orders</h1>

                <div class="admin-table-card">
                    <?php if (empty($orders)): ?>
                        <div class="empty-state" style="padding: var(--space-8) 0;">
                            <div class="empty-state__icon">📦</div>
                            <div class="empty-state__title">No orders found</div>
                            <p class="empty-state__description">You haven't placed any orders yet.</p>
                            <a href="/shop" class="btn btn--outline" style="margin-top: var(--space-4);">Start Shopping</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td style="font-weight: 500;"><?= htmlspecialchars($order['order_number']) ?></td>
                                            <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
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
                                            <td>₹<?= number_format((float)$order['total_amount'], 2) ?></td>
                                            <td>
                                                <a href="/account/orders/<?= $order['id'] ?>" class="btn btn--ghost btn--sm">View Details</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
