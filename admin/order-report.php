<?php
$pageTitle = 'Order Report';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Order Report</h1>
        <p class="page-subtitle">Order throughput, fulfillment, and delivery performance.</p>
    </div>
    <button class="btn btn-admin-primary">Generate Report</button>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Total Orders</div><h3 class="stat-value">12,680</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Delivered</div><h3 class="stat-value">10,420</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Cancelled</div><h3 class="stat-value">436</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Fulfillment</div><h3 class="stat-value">82%</h3></div></div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Week</th><th>Orders</th><th>Delivered</th><th>Cancelled</th><th>Avg. Time</th></tr></thead>
            <tbody>
                <tr><td>Week 1</td><td>1,640</td><td>1,360</td><td>64</td><td>19 min</td></tr>
                <tr><td>Week 2</td><td>1,750</td><td>1,430</td><td>72</td><td>18 min</td></tr>
                <tr><td>Week 3</td><td>1,880</td><td>1,541</td><td>80</td><td>17 min</td></tr>
                <tr><td>Week 4</td><td>1,930</td><td>1,620</td><td>88</td><td>16 min</td></tr>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
