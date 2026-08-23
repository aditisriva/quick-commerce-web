<?php
$pageTitle = 'Order Placed | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="success-wrapper">
    <div class="success-box">
        <div class="success-icon"><i class="bi bi-check-lg"></i></div>
        <h2 class="fw-bold">Order Placed Successfully</h2>
        <p class="text-muted">Your groceries are being prepared for delivery.</p>
        <div class="row g-3 text-start mt-3">
            <div class="col-6">
                <div class="small text-muted">Order ID</div>
                <div class="fw-bold">QK10482</div>
            </div>
            <div class="col-6">
                <div class="small text-muted">Amount</div>
                <div class="fw-bold">₹236</div>
            </div>
            <div class="col-6">
                <div class="small text-muted">Estimated delivery</div>
                <div class="fw-bold">Today, 6:30 PM</div>
            </div>
            <div class="col-6">
                <div class="small text-muted">Delivery address</div>
                <div class="fw-bold">Sector 18, Noida</div>
            </div>
        </div>
        <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
            <a href="track-order.php" class="btn btn-success">Track Order</a>
            <a href="orders.php" class="btn btn-outline-success">View Order</a>
            <a href="index.php" class="btn btn-light">Continue Shopping</a>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
