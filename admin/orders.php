<?php
$pageTitle = 'Manage Orders';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Manage Orders</h1>
        <p class="page-subtitle">Track, assign, and fulfill all customer orders.</p>
    </div>
    <button class="btn btn-admin-primary">Export CSV</button>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-label">All Orders</div><h3 class="stat-value">15,480</h3></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-label">Pending</div><h3 class="stat-value">1,282</h3></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-label">Preparing</div><h3 class="stat-value">842</h3></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-label">Delivered</div><h3 class="stat-value">11,920</h3></div></div>
</div>

<div class="toolbar">
    <div class="col-md-4 px-0"><input type="text" class="search-box" placeholder="Search order ID or customer name..."></div>
    <div class="col-md-2 px-0"><select class="form-select filter-box"><option>Status</option><option>Pending</option><option>Confirmed</option><option>Preparing</option><option>Out for Delivery</option><option>Delivered</option></select></div>
    <div class="col-md-2 px-0"><select class="form-select filter-box"><option>Payment</option><option>UPI</option><option>Card</option><option>COD</option></select></div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Order ID</th><th>Customer</th><th>Date</th><th>Items</th><th>Amount</th><th>Payment</th><th>Delivery Boy</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <tr><td>#QC10245</td><td>Priya Sharma</td><td>23 Aug 2026</td><td>4</td><td>₹1,240</td><td>UPI</td><td>Ravi Kumar</td><td><span class="badge-status badge-warning">Preparing</span></td><td><div class="d-flex gap-2"><a href="order-details.php" class="icon-btn"><i class="bi bi-eye"></i></a><button data-bs-toggle="modal" data-bs-target="#statusModal" class="icon-btn"><i class="bi bi-arrow-repeat"></i></button></div></td></tr>
                <tr><td>#QC10244</td><td>Rohit Verma</td><td>22 Aug 2026</td><td>3</td><td>₹980</td><td>Card</td><td>Deepak</td><td><span class="badge-status badge-success">Delivered</span></td><td><div class="d-flex gap-2"><a href="order-details.php" class="icon-btn"><i class="bi bi-eye"></i></a></div></td></tr>
                <tr><td>#QC10243</td><td>Neha Patel</td><td>21 Aug 2026</td><td>6</td><td>₹1,520</td><td>COD</td><td>Rakesh</td><td><span class="badge-status badge-info">Out for Delivery</span></td><td><div class="d-flex gap-2"><a href="order-details.php" class="icon-btn"><i class="bi bi-eye"></i></a><button class="icon-btn"><i class="bi bi-person-plus"></i></button></div></td></tr>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Order Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">New Status</label>
                <select class="form-select">
                    <option>Pending</option>
                    <option>Confirmed</option>
                    <option>Preparing</option>
                    <option>Ready for Pickup</option>
                    <option>Out for Delivery</option>
                    <option>Delivered</option>
                </select>
            </div>
            <div class="modal-footer">
                <button class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-admin-primary">Save</button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
