<?php
$pageTitle = 'Sales Report';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Sales Report</h1>
        <p class="page-subtitle">Revenue trends, growth insights, and store performance.</p>
    </div>
    <button class="btn btn-admin-primary">Export PDF</button>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Gross Sales</div><h3 class="stat-value">₹12.4L</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Net Sales</div><h3 class="stat-value">₹9.8L</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Avg. Order Value</div><h3 class="stat-value">₹892</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Growth</div><h3 class="stat-value">+18.6%</h3></div></div>
</div>

<div class="panel-card">
    <div class="section-heading"><h3>Monthly Sales</h3></div>
    <div class="chart-box">
        <div class="revenue-bars">
            <div class="bar-col"><div class="bar" style="height: 45%;"></div><small>Jan</small></div>
            <div class="bar-col"><div class="bar" style="height: 52%;"></div><small>Feb</small></div>
            <div class="bar-col"><div class="bar" style="height: 60%;"></div><small>Mar</small></div>
            <div class="bar-col"><div class="bar secondary" style="height: 74%;"></div><small>Apr</small></div>
            <div class="bar-col"><div class="bar" style="height: 69%;"></div><small>May</small></div>
            <div class="bar-col"><div class="bar secondary" style="height: 82%;"></div><small>Jun</small></div>
            <div class="bar-col"><div class="bar" style="height: 88%;"></div><small>Jul</small></div>
            <div class="bar-col"><div class="bar" style="height: 95%;"></div><small>Aug</small></div>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
