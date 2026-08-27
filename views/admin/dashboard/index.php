<?php
/**
 * Admin Dashboard View
 */
require VIEWS_PATH . '/admin/layouts/header.php';
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Overview</h1>
        <p class="admin-page-subtitle">Welcome back to your dashboard.</p>
    </div>
    <div>
        <!-- Date range picker placeholder -->
        <button class="btn btn--outline btn--sm">Last 30 Days ▾</button>
    </div>
</div>

<!-- KPI Grid -->
<div class="dashboard-grid">
    
    <div class="kpi-card">
        <div class="kpi-card__info">
            <h3 class="kpi-card__title">Total Sales</h3>
            <div class="kpi-card__value">₹<?= number_format((float)$stats['total_sales'], 0) ?></div>
            <div class="kpi-card__trend kpi-card__trend--up">
                <span>↑ 12.5%</span> from last month
            </div>
        </div>
        <div class="kpi-card__icon kpi-card__icon--blue">💰</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-card__info">
            <h3 class="kpi-card__title">Total Orders</h3>
            <div class="kpi-card__value"><?= number_format((float)$stats['total_orders']) ?></div>
            <div class="kpi-card__trend kpi-card__trend--up">
                <span>↑ 8.2%</span> from last month
            </div>
        </div>
        <div class="kpi-card__icon kpi-card__icon--purple">🛍️</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-card__info">
            <h3 class="kpi-card__title">Total Customers</h3>
            <div class="kpi-card__value"><?= number_format((float)$stats['total_users']) ?></div>
            <div class="kpi-card__trend kpi-card__trend--up">
                <span>↑ 4.1%</span> from last month
            </div>
        </div>
        <div class="kpi-card__icon kpi-card__icon--green">👥</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-card__info">
            <h3 class="kpi-card__title">Total Products</h3>
            <div class="kpi-card__value"><?= number_format((float)$stats['total_products']) ?></div>
            <div class="kpi-card__trend kpi-card__trend--down">
                <span>↓ 1.2%</span> from last month
            </div>
        </div>
        <div class="kpi-card__icon kpi-card__icon--orange">📦</div>
    </div>

</div>

<!-- Recent Orders Table -->
<div class="admin-table-card">
    <div class="admin-table-header">
        <h2 class="admin-table-title">Recent Orders</h2>
        <a href="/admin/orders" class="btn btn--outline btn--sm">View All</a>
    </div>
    
    <?php if (empty($recentOrders)): ?>
        <div class="empty-state" style="padding: var(--space-8);">
            <div class="empty-state__icon">🛒</div>
            <div class="empty-state__title">No orders yet</div>
            <p class="empty-state__description">When customers place orders, they will appear here.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td>
                                <a href="/admin/orders/<?= htmlspecialchars($order['id']) ?>" style="font-weight: 500;">
                                    <?= htmlspecialchars($order['order_number']) ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></td>
                            <td><?= date('M j, Y g:i A', strtotime($order['created_at'])) ?></td>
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
                                <a href="/admin/orders/<?= htmlspecialchars($order['id']) ?>" class="btn btn--ghost btn--sm">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
