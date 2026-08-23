<?php
$pageTitle = 'Inventory History';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Inventory History</h1>
        <p class="page-subtitle">Track stock movements, updates, and reasons.</p>
    </div>
</div>

<div class="toolbar">
    <div class="col-md-4 px-0"><input type="date" class="search-box"></div>
    <div class="col-md-4 px-0"><select class="form-select filter-box"><option>All Products</option><option>Milk</option><option>Bananas</option></select></div>
    <div class="col-md-3 px-0"><select class="form-select filter-box"><option>All Actions</option><option>Restock</option><option>Adjustment</option><option>Cancelled</option></select></div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Date</th><th>Product</th><th>SKU</th><th>Prev Stock</th><th>Added</th><th>Removed</th><th>New Stock</th><th>Reason</th><th>Updated By</th></tr>
            </thead>
            <tbody>
                <tr><td>18 Aug 2026</td><td>Amul Taaza Milk</td><td>AM-MILK-04</td><td>54</td><td>35</td><td>0</td><td>89</td><td>Purchase order</td><td>Ritika</td></tr>
                <tr><td>17 Aug 2026</td><td>Fresh Bananas</td><td>FR-BAN-12</td><td>18</td><td>0</td><td>6</td><td>12</td><td>Damaged</td><td>Manoj</td></tr>
                <tr><td>15 Aug 2026</td><td>Fresh Tomatoes</td><td>FR-TOM-001</td><td>22</td><td>0</td><td>22</td><td>0</td><td>Sold out</td><td>Shivam</td></tr>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
