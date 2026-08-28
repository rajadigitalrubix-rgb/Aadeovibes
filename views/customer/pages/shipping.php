<?php
$pageTitle = 'Page';
require __DIR__ . '/layout_start.php';
?>

<h3>Processing Time</h3>
        <p>All orders are processed within 1-2 business days. Orders are not shipped or delivered on weekends or holidays.</p>
        
        <h3 class="mt-4">Shipping Rates & Delivery Estimates</h3>
        <p>Shipping charges for your order will be calculated and displayed at checkout.</p>
        <ul style="margin-left: 20px;">
            <li><strong>Standard Shipping:</strong> 3-5 business days</li>
            <li><strong>Express Shipping:</strong> 1-2 business days</li>
        </ul>

        <h3 class="mt-4">Order Tracking</h3>
        <p>You will receive a Shipment Confirmation email once your order has shipped containing your tracking number(s). The tracking number will be active within 24 hours.</p>

<?php require __DIR__ . '/layout_end.php'; ?>