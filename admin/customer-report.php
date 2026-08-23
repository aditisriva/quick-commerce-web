<?php
$pageTitle = 'Customer Report';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Customer Report</h1>
        <p class="page-subtitle">Retention, acquisition, and repeat purchase analysis.</p>
    </div>
    <button class="btn btn-admin-primary">Export CSV</button>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Total Customers</div><h3 class="stat-value">8,420</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">New This Month</div><h3 class="stat-value">432</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Returning</div><h3 class="stat-value">61%</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Avg. Spend</div><h3 class="stat-value">₹2,190</h3></div></div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Customer Segment</th><th>Users</th><th>Orders</th><th>Avg. Order Value</th><th>Retention</th></tr></thead>
            <tbody>
                <tr><td>New Users</td><td>1,420</td><td>1,620</td><td>₹618</td><td>23%</td></tr>
                <tr><td>Returning</td><td>3,680</td><td>6,800</td><td>₹1,120</td><td>68%</td></tr>
                <tr><td>VIP</td><td>1,120</td><td>4,300</td><td>₹2,900</td><td>82%</td></tr>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
