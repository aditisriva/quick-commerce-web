<?php
$pageTitle = 'Customers';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Customers</h1>
        <p class="page-subtitle">Track customer acquisition and activity across the platform.</p>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Total Customers</div><h3 class="stat-value">8,420</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">New Customers</div><h3 class="stat-value">432</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Active</div><h3 class="stat-value">6,180</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Inactive</div><h3 class="stat-value">640</h3></div></div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Profile</th><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Spending</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <tr><td><img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=100&q=80" class="avatar-sm" alt="User"></td><td>Priya Sharma</td><td>priya@example.com</td><td>+91 98765 43210</td><td>24</td><td>₹18,400</td><td><span class="badge-status badge-success">Active</span></td><td><a href="customer-details.php" class="btn btn-admin-outline btn-sm">View</a></td></tr>
                <tr><td><img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=100&q=80" class="avatar-sm" alt="User"></td><td>Rohit Verma</td><td>rohit@example.com</td><td>+91 98123 44455</td><td>18</td><td>₹11,600</td><td><span class="badge-status badge-success">Active</span></td><td><a href="customer-details.php" class="btn btn-admin-outline btn-sm">View</a></td></tr>
                <tr><td><img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&q=80" class="avatar-sm" alt="User"></td><td>Neha Patel</td><td>neha@example.com</td><td>+91 98989 11011</td><td>10</td><td>₹7,250</td><td><span class="badge-status badge-secondary">Inactive</span></td><td><a href="customer-details.php" class="btn btn-admin-outline btn-sm">View</a></td></tr>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
