<?php
/**
 * Checkout Index View
 */
require VIEWS_PATH . '/customer/layouts/header.php';
?>

<div class="container" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    <h1 style="font-family: var(--font-heading); font-size: var(--text-3xl); margin-bottom: var(--space-8);">Checkout</h1>

    <?php if (!empty($flash['error'])): ?>
        <div class="alert alert--error" style="margin-bottom: var(--space-6);">
            <?= htmlspecialchars($flash['error']) ?>
        </div>
    <?php endif; ?>

    <form action="/checkout" method="POST" id="checkout-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        
        <div style="display: grid; grid-template-columns: 1fr; gap: var(--space-8);">
            <style>
                @media (min-width: 992px) {
                    .checkout-grid { grid-template-columns: 2fr 1fr; }
                }
            </style>
            <div class="checkout-grid" style="display: grid; gap: var(--space-8); align-items: start;">
                
                <!-- Left Column: Details -->
                <div style="display: flex; flex-direction: column; gap: var(--space-8);">
                    
                    <!-- Contact Info -->
                    <section class="admin-table-card" style="padding: var(--space-6);">
                        <h2 style="font-size: var(--text-xl); margin-bottom: var(--space-4);">Contact Information</h2>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4);">
                            <div class="form-group">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-input" disabled value="<?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-input" disabled value="<?= htmlspecialchars($user['email']) ?>">
                            </div>
                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label class="form-label">Phone</label>
                                <input type="tel" class="form-input" disabled value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                            </div>
                        </div>
                    </section>

                    <!-- Shipping Address -->
                    <section class="admin-table-card" style="padding: var(--space-6);">
                        <h2 style="font-size: var(--text-xl); margin-bottom: var(--space-4);">Shipping Address</h2>
                        
                        <div class="form-group" style="margin-bottom: var(--space-4);">
                            <label for="address" class="form-label">Street Address</label>
                            <input type="text" id="address" name="address" class="form-input" required placeholder="House number and street name">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4);">
                            <div class="form-group">
                                <label for="city" class="form-label">Town / City</label>
                                <input type="text" id="city" name="city" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label for="state" class="form-label">State</label>
                                <input type="text" id="state" name="state" class="form-input" required>
                            </div>
                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label for="pincode" class="form-label">PIN Code</label>
                                <input type="text" id="pincode" name="pincode" class="form-input" required>
                            </div>
                        </div>
                    </section>

                    <!-- Payment Method -->
                    <section class="admin-table-card" style="padding: var(--space-6);">
                        <h2 style="font-size: var(--text-xl); margin-bottom: var(--space-4);">Payment Method</h2>
                        
                        <div style="display: flex; flex-direction: column; gap: var(--space-3);">
                            <label style="display: flex; align-items: center; gap: var(--space-3); padding: var(--space-4); border: 1px solid var(--color-gray-200); border-radius: var(--radius-md); cursor: pointer;">
                                <input type="radio" name="payment_method" value="razorpay" checked>
                                <span style="font-weight: 500;">Pay Online (Credit/Debit Card, UPI, NetBanking)</span>
                            </label>
                            
                            <label style="display: flex; align-items: center; gap: var(--space-3); padding: var(--space-4); border: 1px solid var(--color-gray-200); border-radius: var(--radius-md); cursor: pointer;">
                                <input type="radio" name="payment_method" value="cod">
                                <span style="font-weight: 500;">Cash on Delivery (COD)</span>
                            </label>
                        </div>
                    </section>

                </div>

                <!-- Right Column: Order Summary -->
                <aside class="admin-table-card" style="padding: var(--space-6); position: sticky; top: var(--space-8);">
                    <h2 style="font-size: var(--text-xl); margin-bottom: var(--space-6);">Order Summary</h2>
                    
                    <div style="display: flex; flex-direction: column; gap: var(--space-4); margin-bottom: var(--space-6);">
                        <?php foreach ($cartItems as $item): ?>
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: var(--space-4);">
                                <div>
                                    <div style="font-weight: 500;"><?= htmlspecialchars($item['product']['name']) ?></div>
                                    <div style="font-size: var(--text-sm); color: var(--color-gray-500);">
                                        Qty: <?= $item['quantity'] ?>
                                        <?php if ($item['size']): ?> | Size: <?= htmlspecialchars($item['size']) ?><?php endif; ?>
                                        <?php if ($item['color']): ?> | Color: <?= htmlspecialchars($item['color']) ?><?php endif; ?>
                                    </div>
                                </div>
                                <div style="font-weight: 500;">₹<?= number_format((float)$item['line_total'], 2) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div style="border-top: 1px solid var(--color-gray-200); padding-top: var(--space-4); margin-bottom: var(--space-6);">
                        <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-2);">
                            <span style="color: var(--color-gray-600);">Subtotal</span>
                            <span style="font-weight: 500;">₹<?= number_format((float)$subtotal, 2) ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-2);">
                            <span style="color: var(--color-gray-600);">Shipping</span>
                            <span style="font-weight: 500;"><?= $shipping == 0 ? 'Free' : '₹' . number_format((float)$shipping, 2) ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-top: var(--space-4); padding-top: var(--space-4); border-top: 1px solid var(--color-gray-200); font-size: var(--text-lg); font-weight: var(--weight-bold);">
                            <span>Total</span>
                            <span>₹<?= number_format((float)$total, 2) ?></span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn--primary btn--full btn--lg">Place Order</button>
                    
                    <div style="margin-top: var(--space-4); text-align: center; font-size: var(--text-sm); color: var(--color-gray-500);">
                        🔒 Secure Checkout
                    </div>
                </aside>

            </div>
        </div>
    </form>
</div>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
