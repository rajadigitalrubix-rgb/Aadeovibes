<?php
/**
 * Admin Order Detail View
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
            <a href="/admin/orders" style="color: var(--color-gray-600); text-decoration: none;">&larr; Back to Orders</a>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-6);">
            <div>
                <h1 style="font-size: var(--text-2xl); font-family: var(--font-heading); margin-bottom: var(--space-2);">
                    Order #<?= htmlspecialchars($order['order_number']) ?>
                </h1>
                <div style="color: var(--color-gray-500); font-size: var(--text-sm);">
                    Placed on <?= date('M j, Y g:i A', strtotime($order['created_at'])) ?>
                </div>
            </div>
            
            <!-- Update Status Form -->
            <form action="/admin/orders/<?= $order['id'] ?>/status" method="POST" style="display: flex; gap: var(--space-2); align-items: center;">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <select name="status" class="form-input" style="width: auto;" <?= $order['status'] === 'cancelled' ? 'disabled' : '' ?>>
                    <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                    <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
                <button type="submit" class="btn btn--primary btn--sm" <?= $order['status'] === 'cancelled' ? 'disabled' : '' ?>>Update</button>
            </form>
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

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-6);">
            
            <!-- Items Table -->
            <div class="admin-table-card">
                <div style="padding: var(--space-4); border-bottom: 1px solid var(--color-gray-200);">
                    <h3 style="font-size: var(--text-lg); margin: 0;">Order Items</h3>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 500;"><?= htmlspecialchars($item['product_name']) ?></div>
                                    </td>
                                    <td>₹<?= number_format((float)$item['price'], 2) ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td style="font-weight: 500;">₹<?= number_format((float)$item['total'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div style="padding: var(--space-4); text-align: right; border-top: 1px solid var(--color-gray-200);">
                    <div style="font-size: var(--text-xl); font-weight: var(--weight-bold);">
                        Total: ₹<?= number_format((float)$order['total_amount'], 2) ?>
                    </div>
                </div>
            </div>

            <!-- Customer & Shipping details -->
            <div style="display: flex; flex-direction: column; gap: var(--space-6);">
                
                <div class="admin-table-card" style="padding: var(--space-4);">
                    <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-4);">Customer Details</h3>
                    <div style="font-weight: 500; margin-bottom: var(--space-1);">
                        <?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?>
                    </div>
                    <div style="color: var(--color-gray-600); margin-bottom: var(--space-1);">
                        <a href="mailto:<?= htmlspecialchars($order['email']) ?>" style="color: inherit;"><?= htmlspecialchars($order['email']) ?></a>
                    </div>
                    <div style="color: var(--color-gray-600);">
                        <a href="tel:<?= htmlspecialchars($order['phone'] ?? '') ?>" style="color: inherit;"><?= htmlspecialchars($order['phone'] ?? 'No phone provided') ?></a>
                    </div>
                </div>

                <div class="admin-table-card" style="padding: var(--space-4);">
                    <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-4);">Shipping Address</h3>
                    <div style="color: var(--color-gray-600); line-height: 1.5;">
                        <?= htmlspecialchars($order['shipping_address']) ?><br>
                        <?= htmlspecialchars($order['shipping_city']) ?>, <?= htmlspecialchars($order['shipping_state']) ?> <?= htmlspecialchars($order['shipping_pincode']) ?>
                    </div>
                </div>

                <div class="admin-table-card" style="padding: var(--space-4);">
                    <h3 style="font-size: var(--text-lg); margin-bottom: var(--space-4);">Payment Information</h3>
                    <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-2);">
                        <span style="color: var(--color-gray-600);">Method:</span>
                        <span style="font-weight: 500; text-transform: uppercase;"><?= htmlspecialchars($order['payment_method']) ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--color-gray-600);">Status:</span>
                        <span style="font-weight: 500; text-transform: uppercase;"><?= htmlspecialchars($order['payment_status']) ?></span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>
