<?php
/**
 * Checkout Success View
 */
require VIEWS_PATH . '/customer/layouts/header.php';
?>

<div class="container" style="padding-top: var(--space-16); padding-bottom: var(--space-24); text-align: center;">
    <div style="max-width: 600px; margin: 0 auto;">
        
        <div style="width: 80px; height: 80px; background: var(--color-success); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; margin: 0 auto var(--space-6);">
            ✓
        </div>
        
        <h1 style="font-family: var(--font-heading); font-size: var(--text-4xl); margin-bottom: var(--space-4);">Order Successful!</h1>
        
        <p style="font-size: var(--text-lg); color: var(--color-gray-600); margin-bottom: var(--space-8);">
            Thank you for shopping with Aadeo Vibes. Your order has been placed successfully.
        </p>
        
        <div class="admin-table-card" style="padding: var(--space-6); text-align: left; margin-bottom: var(--space-8);">
            <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-4); padding-bottom: var(--space-4); border-bottom: 1px solid var(--color-gray-200);">
                <span style="color: var(--color-gray-600);">Order Number:</span>
                <span style="font-weight: 500;"><?= htmlspecialchars($order['order_number']) ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-4); padding-bottom: var(--space-4); border-bottom: 1px solid var(--color-gray-200);">
                <span style="color: var(--color-gray-600);">Total Amount:</span>
                <span style="font-weight: 500;">₹<?= number_format((float)$order['total_amount'], 2) ?></span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span style="color: var(--color-gray-600);">Payment Method:</span>
                <span style="font-weight: 500; text-transform: uppercase;"><?= htmlspecialchars($order['payment_method']) ?></span>
            </div>
        </div>
        
        <div style="display: flex; gap: var(--space-4); justify-content: center;">
            <a href="/shop" class="btn btn--outline">Continue Shopping</a>
            <a href="/account" class="btn btn--primary">View My Account</a>
        </div>
        
    </div>
</div>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
