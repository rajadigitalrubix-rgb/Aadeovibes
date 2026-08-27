<?php
/**
 * Customer Account Dashboard View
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
                <div style="text-align: center; margin-bottom: var(--space-6);">
                    <div style="width: 64px; height: 64px; background: var(--color-charcoal); color: var(--color-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: var(--text-2xl); font-weight: var(--weight-bold); margin: 0 auto var(--space-3);">
                        <?= strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)) ?>
                    </div>
                    <h2 style="font-size: var(--text-lg); margin-bottom: var(--space-1);"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h2>
                    <p style="font-size: var(--text-sm); color: var(--color-gray-500);"><?= htmlspecialchars($user['email']) ?></p>
                </div>
                
                <nav style="display: flex; flex-direction: column; gap: var(--space-2);">
                    <a href="/account" style="padding: var(--space-3); background: var(--color-white); border-radius: var(--radius-md); font-weight: var(--weight-medium); color: var(--color-charcoal); text-decoration: none; box-shadow: var(--shadow-sm);">Dashboard</a>
                    <a href="/account/profile" style="padding: var(--space-3); border-radius: var(--radius-md); color: var(--color-gray-600); text-decoration: none;">Edit Profile</a>
                    <a href="#" style="padding: var(--space-3); border-radius: var(--radius-md); color: var(--color-gray-600); text-decoration: none;">Addresses</a>
                    <form action="/logout" method="POST" style="margin-top: var(--space-4);">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <button type="submit" style="width: 100%; text-align: left; padding: var(--space-3); background: none; border: none; color: var(--color-error); cursor: pointer; font-family: inherit; font-size: inherit;">Log Out</button>
                    </form>
                </nav>
            </aside>

            <!-- Main Content -->
            <div>
                <h1 style="font-family: var(--font-heading); font-size: var(--text-3xl); margin-bottom: var(--space-6);">
                    Welcome back, <?= htmlspecialchars($user['first_name']) ?>!
                </h1>

                <?php if (!empty($flash['success'])): ?>
                    <div class="alert alert--success" style="margin-bottom: var(--space-6);">
                        <?= htmlspecialchars($flash['success']) ?>
                    </div>
                <?php endif; ?>

                <div class="admin-table-card" style="margin-bottom: var(--space-8);">
                    <div style="padding: var(--space-6); border-bottom: 1px solid var(--color-gray-200); display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="font-size: var(--text-lg); margin: 0;">Recent Orders</h3>
                        <a href="#" style="font-size: var(--text-sm); color: var(--color-charcoal); text-decoration: underline;">View All</a>
                    </div>
                    
                    <?php if (empty($orders)): ?>
                        <div class="empty-state" style="padding: var(--space-8) 0;">
                            <div class="empty-state__icon">🛍️</div>
                            <div class="empty-state__title">No orders yet</div>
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
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td style="font-weight: 500;">
                                                <a href="#" style="color: inherit; text-decoration: underline;"><?= htmlspecialchars($order['order_number']) ?></a>
                                            </td>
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
                                            <td style="text-align: right;">
                                                <a href="#" class="btn btn--ghost btn--sm">Details</a>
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
