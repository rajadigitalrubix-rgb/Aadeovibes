<?php
/**
 * Razorpay Payment View
 */
require VIEWS_PATH . '/customer/layouts/header.php';
?>

<div class="container" style="padding-top: var(--space-16); padding-bottom: var(--space-16); text-align: center; min-height: 60vh;">
    
    <div class="admin-table-card" style="max-width: 500px; margin: 0 auto; padding: var(--space-8);">
        <h1 style="font-family: var(--font-heading); font-size: var(--text-2xl); margin-bottom: var(--space-4);">Complete Your Payment</h1>
        
        <p style="color: var(--color-gray-600); margin-bottom: var(--space-6);">
            Please do not refresh this page or click the back button while the payment is processing.
        </p>

        <div style="font-size: var(--text-3xl); font-weight: var(--weight-bold); margin-bottom: var(--space-8);">
            ₹<?= number_format((float)$total, 2) ?>
        </div>

        <!-- The form that handles the post-payment submission to our server -->
        <form action="/checkout/verify" method="POST" id="razorpay-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
            <input type="hidden" name="order_number" value="<?= htmlspecialchars($orderNumber) ?>">
            <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
            <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
            <input type="hidden" name="razorpay_signature" id="razorpay_signature">
            
            <!-- Fallback button if script doesn't open automatically -->
            <button type="button" id="rzp-button1" class="btn btn--primary btn--lg" style="width: 100%;">
                Pay Now
            </button>
        </form>
    </div>

</div>

<!-- Load Razorpay Checkout SDK -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var options = {
        "key": "<?= htmlspecialchars($keyId) ?>", 
        "amount": "<?= (int)($total * 100) ?>", // Amount is in currency subunits. 
        "currency": "INR",
        "name": "Aadeo Vibes",
        "description": "Order <?= htmlspecialchars($orderNumber) ?>",
        "image": "/images/logo.png", // Replace with your actual logo URL
        "order_id": "<?= htmlspecialchars($razorpayOrderId) ?>",
        "handler": function (response){
            // Upon successful payment, set the hidden fields and submit the form for backend verification
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
            document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
            document.getElementById('razorpay_signature').value = response.razorpay_signature;
            
            document.getElementById('razorpay-form').submit();
        },
        "prefill": {
            "name": "<?= htmlspecialchars($user) ?>",
            "email": "<?= htmlspecialchars($email) ?>",
            "contact": "<?= htmlspecialchars($phone) ?>"
        },
        "theme": {
            "color": "#1F2937" // Matches --color-charcoal
        }
    };
    
    var rzp1 = new Razorpay(options);
    
    rzp1.on('payment.failed', function (response){
        alert("Payment failed! Reason: " + response.error.description);
        // Could optionally redirect to cart or orders page
        window.location.href = '/checkout';
    });

    // Auto-open the checkout modal when this page loads
    document.getElementById('rzp-button1').onclick = function(e){
        rzp1.open();
        e.preventDefault();
    }
    
    // Auto-trigger
    window.onload = function() {
        document.getElementById('rzp-button1').click();
    };
</script>

<?php require VIEWS_PATH . '/customer/layouts/footer.php'; ?>
