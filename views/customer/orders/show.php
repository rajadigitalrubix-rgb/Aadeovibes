<?php
/**
 * Customer Order Detail View
 */
require VIEWS_PATH . '/customer/layouts/header.php';
?>

<div class="container" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    
    <div style="margin-bottom: var(--space-6);">
        <a href="/account/orders" style="color: var(--color-gray-600); text-decoration: none;">&larr; Back to Orders</a>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-6);">
        <div>
            <h1 style="font-family: var(--font-heading); font-size: var(--text-3xl); margin-bottom: var(--space-2);">
                Order #<?= htmlspecialchars($order['order_number']) ?>
            </h1>
            <p style="color: var(--color-gray-500);">Placed on <?= date('F j, Y', strtotime($order['created_at'])) ?></p>
        </div>
        <div>
            <?php
            $statusClass = match($order['status']) {
                'completed'  => 'status-badge--success',
                'processing' => 'status-badge--info',
                'pending'    => 'status-badge--warning',
                'cancelled'  => 'status-badge--error',
                default      => 'status-badge--neutral'
            };
            ?>
            <span class="status-badge <?= $statusClass ?>" style="font-size: var(--text-sm); padding: var(--space-2) var(--space-3);">
                <?= htmlspecialchars(ucfirst($order['status'])) ?>
            </span>
        </div>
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

    <div style="display: grid; grid-template-columns: 1fr; gap: var(--space-8);">
        <style>
            @media (min-width: 992px) {
                .order-layout { grid-template-columns: 2fr 1fr; }
            }
        </style>
        
        <div class="order-layout" style="display: grid; gap: var(--space-8); align-items: start;">
            
            <!-- Items -->
            <div class="admin-table-card">
                <div style="padding: var(--space-6); border-bottom: 1px solid var(--color-gray-200);">
                    <h2 style="font-size: var(--text-xl); margin: 0;">Order Items</h2>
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
            </div>

            <!-- Summary & Details -->
            <div style="display: flex; flex-direction: column; gap: var(--space-6);">
                <div class="admin-table-card" style="padding: var(--space-6);">
                    <h2 style="font-size: var(--text-xl); margin-bottom: var(--space-6);">Summary</h2>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-3);">
                        <span style="color: var(--color-gray-600);">Payment Method</span>
                        <span style="text-transform: uppercase;"><?= htmlspecialchars($order['payment_method']) ?></span>
                    </div>
                    
                    <div style="border-top: 1px solid var(--color-gray-200); margin: var(--space-4) 0;"></div>
                    
                    <div style="display: flex; justify-content: space-between; font-size: var(--text-xl); font-weight: var(--weight-bold);">
                        <span>Total</span>
                        <span>₹<?= number_format((float)$order['total_amount'], 2) ?></span>
                    </div>
                </div>

                <div class="admin-table-card" style="padding: var(--space-6);">
                    <h2 style="font-size: var(--text-xl); margin-bottom: var(--space-4);">Shipping Address</h2>
                    <p style="color: var(--color-gray-600); line-height: 1.6;">
                        <?= htmlspecialchars($order['shipping_address']) ?><br>
                        <?= htmlspecialchars($order['shipping_city']) ?>, <?= htmlspecialchars($order['shipping_state']) ?> <?= htmlspecialchars($order['shipping_pincode']) ?>
                    </p>
                </div>

                <?php if ($order['status'] === 'pending'): ?>
                    <form action="/account/orders/<?= $order['id'] ?>/cancel" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <button type="submit" class="btn btn--outline btn--full" style="color: var(--color-error); border-color: var(--color-error);">Cancel Order</button>
                    </form>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
