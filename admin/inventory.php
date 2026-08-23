<?php
$pageTitle = 'Inventory';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Inventory</h1>
        <p class="page-subtitle">Track live stock and replenish products efficiently.</p>
    </div>
    <button class="btn btn-admin-primary"><i class="bi bi-arrow-repeat me-2"></i>Update Batch</button>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Total Products</div><h3 class="stat-value">1,240</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">In Stock</div><h3 class="stat-value">1,025</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Low Stock</div><h3 class="stat-value">142</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Out of Stock</div><h3 class="stat-value">73</h3></div></div>
</div>

<div class="toolbar">
    <div class="col-md-4 px-0"><input type="text" class="search-box" placeholder="Search inventory..."></div>
    <div class="col-md-3 px-0"><select class="form-select filter-box"><option>All Categories</option><option>Fruits & Vegetables</option><option>Dairy</option></select></div>
    <div class="col-md-3 px-0"><select class="form-select filter-box"><option>Stock status</option><option>In Stock</option><option>Low Stock</option><option>Out of Stock</option></select></div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Product</th><th>SKU</th><th>Category</th><th>Current Stock</th><th>Minimum</th><th>Status</th><th>Last Updated</th><th>Action</th></tr>
            </thead>
            <tbody>
                <tr><td>Amul Taaza Milk</td><td>AM-MILK-04</td><td>Dairy</td><td>89</td><td>30</td><td><span class="badge-status badge-success">In Stock</span></td><td>2 hours ago</td><td><button class="btn btn-admin-outline btn-sm">Update Stock</button></td></tr>
                <tr><td>Fresh Bananas</td><td>FR-BAN-12</td><td>Fruits</td><td>12</td><td>30</td><td><span class="badge-status badge-warning">Low</span></td><td>5 hours ago</td><td><button class="btn btn-admin-outline btn-sm">Update Stock</button></td></tr>
                <tr><td>Lay's Classic Chips</td><td>SN-CHP-08</td><td>Snacks</td><td>17</td><td>20</td><td><span class="badge-status badge-danger">Low</span></td><td>1 day ago</td><td><button class="btn btn-admin-outline btn-sm">Update Stock</button></td></tr>
                <tr><td>Fresh Tomatoes</td><td>FR-TOM-001</td><td>Vegetables</td><td>0</td><td>20</td><td><span class="badge-status badge-danger">Out of Stock</span></td><td>2 days ago</td><td><button class="btn btn-admin-outline btn-sm">Update Stock</button></td></tr>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
