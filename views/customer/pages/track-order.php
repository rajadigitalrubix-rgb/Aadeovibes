<?php
$pageTitle = 'Page';
require __DIR__ . '/layout_start.php';
?>

<p>Please enter your order number and email address below to track your order.</p>
        <form action="/track-order" method="GET" class="mt-4" style="max-width: 500px;">
            <div class="mb-3">
                <label for="order_number" class="form-label">Order Number</label>
                <input type="text" id="order_number" name="order_number" class="form-input" required placeholder="e.g. ORD-12345">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-input" required placeholder="Email used for the order">
            </div>
            <button type="submit" class="btn btn--primary w-100">Track Order</button>
        </form>

<?php require __DIR__ . '/layout_end.php'; ?>