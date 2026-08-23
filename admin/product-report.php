<?php
$pageTitle = 'Product Report';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Product Report</h1>
        <p class="page-subtitle">Best selling items and catalog performance trends.</p>
    </div>
    <button class="btn btn-admin-primary">Download Report</button>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Top Product</div><h3 class="stat-value">Amul Milk</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Units Sold</div><h3 class="stat-value">1,381</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Revenue</div><h3 class="stat-value">₹48,335</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Avg. Rating</div><h3 class="stat-value">4.8/5</h3></div></div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Product</th><th>Category</th><th>Units Sold</th><th>Revenue</th><th>Stock</th></tr></thead>
            <tbody>
                <tr><td>Amul Taaza Milk</td><td>Dairy</td><td>1,381</td><td>₹48,335</td><td>89</td></tr>
                <tr><td>Aashirvaad Atta</td><td>Grains</td><td>1,012</td><td>₹41,480</td><td>64</td></tr>
                <tr><td>Orange Juice</td><td>Beverages</td><td>864</td><td>₹29,240</td><td>44</td></tr>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
