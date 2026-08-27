<?php
/**
 * Customer Cart View
 */
require VIEWS_PATH . '/customer/layouts/header.php';
?>

<div class="container" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    
    <h1 style="font-family: var(--font-heading); font-size: var(--text-4xl); margin-bottom: var(--space-8); text-align: center;">
        Your Cart
    </h1>

    <?php if (empty($cartItems)): ?>
        <div class="empty-state" style="padding: var(--space-12) 0;">
            <div class="empty-state__icon">🛒</div>
            <div class="empty-state__title">Your cart is empty</div>
            <p class="empty-state__description">Looks like you haven't added anything to your cart yet.</p>
            <a href="/shop" class="btn btn--primary" style="margin-top: var(--space-6);">Continue Shopping</a>
        </div>
    <?php else: ?>
        <form action="/cart/update" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            
            <div style="display: grid; gap: var(--space-12); grid-template-columns: 1fr;">
                <style>
                    @media (min-width: 1024px) {
                        .cart-layout { grid-template-columns: 2fr 1fr !important; }
                    }
                </style>
                <div class="cart-layout" style="display: grid; gap: var(--space-8);">
                    
                    <!-- Cart Items -->
                    <div>
                        <div class="table-responsive">
                            <table class="admin-table" style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="border-bottom: 2px solid var(--color-gray-200);">
                                        <th style="padding: var(--space-4) 0; text-align: left; text-transform: uppercase; font-size: var(--text-xs); color: var(--color-gray-500);">Product</th>
                                        <th style="padding: var(--space-4) 0; text-align: center; text-transform: uppercase; font-size: var(--text-xs); color: var(--color-gray-500);">Quantity</th>
                                        <th style="padding: var(--space-4) 0; text-align: right; text-transform: uppercase; font-size: var(--text-xs); color: var(--color-gray-500);">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cartItems as $key => $item): ?>
                                        <tr style="border-bottom: 1px solid var(--color-gray-200);">
                                            <td style="padding: var(--space-4) 0;">
                                                <div style="display: flex; gap: var(--space-4);">
                                                    <a href="/product/<?= htmlspecialchars($item['product']['slug']) ?>" style="display: block; width: 80px; aspect-ratio: 3/4; background: var(--color-gray-200); flex-shrink: 0;"></a>
                                                    <div>
                                                        <a href="/product/<?= htmlspecialchars($item['product']['slug']) ?>" style="font-weight: var(--weight-medium); color: var(--color-charcoal); text-decoration: none; display: block; margin-bottom: var(--space-1);">
                                                            <?= htmlspecialchars($item['product']['name']) ?>
                                                        </a>
                                                        <div style="color: var(--color-gray-500); font-size: var(--text-sm); margin-bottom: var(--space-2);">
                                                            ₹<?= number_format((float)$item['product']['price'], 2) ?>
                                                        </div>
                                                        <div style="font-size: var(--text-xs); color: var(--color-gray-500); margin-bottom: var(--space-2);">
                                                            <?php if ($item['color']): ?>Color: <?= htmlspecialchars($item['color']) ?> <br><?php endif; ?>
                                                            <?php if ($item['size']): ?>Size: <?= htmlspecialchars($item['size']) ?><?php endif; ?>
                                                        </div>
                                                        <a href="/cart/remove/<?= htmlspecialchars($key) ?>" style="font-size: var(--text-xs); color: var(--color-error); text-decoration: underline;">Remove</a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="padding: var(--space-4) 0; text-align: center; vertical-align: middle;">
                                                <div class="quantity-selector" style="margin: 0 auto;">
                                                    <button type="button" class="quantity-btn" onclick="this.nextElementSibling.stepDown()">-</button>
                                                    <input type="number" name="quantity[<?= htmlspecialchars($key) ?>]" value="<?= $item['quantity'] ?>" min="0" max="99" class="quantity-input">
                                                    <button type="button" class="quantity-btn" onclick="this.previousElementSibling.stepUp()">+</button>
                                                </div>
                                            </td>
                                            <td style="padding: var(--space-4) 0; text-align: right; vertical-align: middle; font-weight: var(--weight-medium);">
                                                ₹<?= number_format((float)$item['line_total'], 2) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div style="margin-top: var(--space-6); text-align: right;">
                            <button type="submit" class="btn btn--outline btn--sm">Update Cart</button>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div>
                        <div style="background: var(--color-gray-100); padding: var(--space-6); border-radius: var(--radius-lg);">
                            <h2 style="font-size: var(--text-lg); margin-bottom: var(--space-6); border-bottom: 1px solid var(--color-gray-200); padding-bottom: var(--space-4);">Order Summary</h2>
                            
                            <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-4);">
                                <span style="color: var(--color-gray-600);">Subtotal</span>
                                <span>₹<?= number_format((float)$subtotal, 2) ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-4);">
                                <span style="color: var(--color-gray-600);">Shipping</span>
                                <span>Calculated at checkout</span>
                            </div>
                            
                            <div style="display: flex; justify-content: space-between; margin-top: var(--space-6); padding-top: var(--space-4); border-top: 1px solid var(--color-gray-200); font-weight: var(--weight-bold); font-size: var(--text-xl);">
                                <span>Total</span>
                                <span>₹<?= number_format((float)$subtotal, 2) ?></span>
                            </div>

                            <p style="font-size: var(--text-xs); color: var(--color-gray-500); text-align: center; margin: var(--space-4) 0 var(--space-6);">
                                Taxes and shipping calculated at checkout.
                            </p>

                            <a href="/checkout" class="btn btn--primary btn--full" style="padding: var(--space-4);">Proceed to Checkout</a>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
