<?php
$pageTitle = 'Delivery Boy Details';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Ravi Kumar</h1>
        <p class="page-subtitle">Delivery boy profile, assigned orders and route analytics.</p>
    </div>
    <button class="btn btn-admin-primary">Assign Route</button>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="panel-card text-center">
            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80" class="avatar-lg mb-3" alt="Ravi">
            <h4 class="mb-1">Ravi Kumar</h4>
            <p class="text-muted mb-3">Delivery Executive</p>
            <div class="d-grid gap-2 text-start">
                <div><strong>Phone:</strong> +91 98980 12345</div>
                <div><strong>Area:</strong> Noida Sector 62</div>
                <div><strong>Assigned Orders:</strong> 14</div>
                <div><strong>Rating:</strong> 4.9 / 5</div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="panel-card">
            <div class="section-heading"><h3>Recent Assignments</h3></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Order ID</th><th>Customer</th><th>Time</th><th>Status</th></tr></thead>
                    <tbody>
                        <tr><td>#QC10245</td><td>Priya Sharma</td><td>12:45 PM</td><td><span class="badge-status badge-warning">Out for Delivery</span></td></tr>
                        <tr><td>#QC10230</td><td>Rohit Verma</td><td>10:25 AM</td><td><span class="badge-status badge-success">Delivered</span></td></tr>
                        <tr><td>#QC10206</td><td>Neha Patel</td><td>09:50 AM</td><td><span class="badge-status badge-success">Delivered</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
