<?php
$pageTitle = 'Payments';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Payments</h1>
        <p class="page-subtitle">Payment gateways, settlements, and reconciliation reports.</p>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="stat-label">Total Payments</div><h3 class="stat-value">₹4.8L</h3></div></div>
    <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="stat-label">UPI</div><h3 class="stat-value">₹2.1L</h3></div></div>
    <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="stat-label">Card</div><h3 class="stat-value">₹1.6L</h3></div></div>
    <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="stat-label">COD</div><h3 class="stat-value">₹1.1L</h3></div></div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Transaction ID</th><th>Customer</th><th>Mode</th><th>Date</th><th>Amount</th><th>Status</th></tr>
            </thead>
            <tbody>
                <tr><td>TXN-98452</td><td>Priya Sharma</td><td>UPI</td><td>23 Aug 2026</td><td>₹1,240</td><td><span class="badge-status badge-success">Success</span></td></tr>
                <tr><td>TXN-98416</td><td>Rohit Verma</td><td>Card</td><td>22 Aug 2026</td><td>₹980</td><td><span class="badge-status badge-success">Success</span></td></tr>
                <tr><td>TXN-98390</td><td>Neha Patel</td><td>COD</td><td>21 Aug 2026</td><td>₹660</td><td><span class="badge-status badge-warning">Pending</span></td></tr>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
