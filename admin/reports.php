<?php
$pageTitle = 'Reports';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Reports</h1>
        <p class="page-subtitle">Track sales, customer retention, and product performance.</p>
    </div>
    <button class="btn btn-admin-primary">Download Report</button>
</div>

<div class="row g-3 mb-3">
    <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="stat-label">Revenue</div><h3 class="stat-value">₹4.8L</h3></div></div>
    <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="stat-label">Orders</div><h3 class="stat-value">12,680</h3></div></div>
    <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="stat-label">Conversion</div><h3 class="stat-value">3.8%</h3></div></div>
    <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="stat-label">Retention</div><h3 class="stat-value">61%</h3></div></div>
</div>

<div class="panel-card">
    <div class="section-heading"><h3>Sales Performance</h3></div>
    <div class="chart-box large">
        <div class="revenue-bars">
            <div class="bar-col"><div class="bar" style="height: 40%;"></div><small>Jan</small></div>
            <div class="bar-col"><div class="bar" style="height: 46%;"></div><small>Feb</small></div>
            <div class="bar-col"><div class="bar" style="height: 50%;"></div><small>Mar</small></div>
            <div class="bar-col"><div class="bar secondary" style="height: 62%;"></div><small>Apr</small></div>
            <div class="bar-col"><div class="bar" style="height: 68%;"></div><small>May</small></div>
            <div class="bar-col"><div class="bar" style="height: 75%;"></div><small>Jun</small></div>
            <div class="bar-col"><div class="bar secondary" style="height: 82%;"></div><small>Jul</small></div>
            <div class="bar-col"><div class="bar" style="height: 88%;"></div><small>Aug</small></div>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
