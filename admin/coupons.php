<?php
$pageTitle = 'Coupons';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Coupons & Offers</h1>
        <p class="page-subtitle">Create and manage promotional campaigns for customer acquisition.</p>
    </div>
    <button class="btn btn-admin-primary"><i class="bi bi-plus-lg me-2"></i>Create Coupon</button>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Coupon</th><th>Type</th><th>Value</th><th>Min Order</th><th>Used</th><th>Status</th><th>Expiry</th><th>Action</th></tr>
            </thead>
            <tbody>
                <tr><td>WELCOME10</td><td>Percentage</td><td>10%</td><td>₹499</td><td>312</td><td><span class="badge-status badge-success">Active</span></td><td>30 Sep 2026</td><td><button class="icon-btn"><i class="bi bi-pencil"></i></button></td></tr>
                <tr><td>SUPER50</td><td>Fixed</td><td>₹50</td><td>₹799</td><td>189</td><td><span class="badge-status badge-success">Active</span></td><td>18 Sep 2026</td><td><button class="icon-btn"><i class="bi bi-pencil"></i></button></td></tr>
                <tr><td>FREESHIP</td><td>Shipping</td><td>Free</td><td>₹999</td><td>241</td><td><span class="badge-status badge-secondary">Expired</span></td><td>08 Aug 2026</td><td><button class="icon-btn"><i class="bi bi-pencil"></i></button></td></tr>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
