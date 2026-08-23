<?php
$pageTitle = 'Customer Details';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Customer Profile</h1>
        <p class="page-subtitle">Detailed customer activity and order history.</p>
    </div>
    <button class="btn btn-admin-primary">Send Notification</button>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="panel-card text-center">
            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80" class="avatar-lg mb-3" alt="Priya">
            <h4 class="mb-1">Priya Sharma</h4>
            <p class="text-muted mb-3">priya@example.com</p>
            <div class="d-grid gap-2 text-start">
                <div><strong>Phone:</strong> +91 98765 43210</div>
                <div><strong>Joined:</strong> 12 Jan 2025</div>
                <div><strong>Orders:</strong> 24</div>
                <div><strong>Spend:</strong> ₹18,400</div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="panel-card">
            <div class="section-heading"><h3>Recent Orders</h3></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Order ID</th><th>Items</th><th>Date</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        <tr><td>#QC10245</td><td>4</td><td>23 Aug 2026</td><td>₹1,240</td><td><span class="badge-status badge-warning">Preparing</span></td></tr>
                        <tr><td>#QC10211</td><td>3</td><td>18 Aug 2026</td><td>₹900</td><td><span class="badge-status badge-success">Delivered</span></td></tr>
                        <tr><td>#QC10187</td><td>6</td><td>08 Aug 2026</td><td>₹1,510</td><td><span class="badge-status badge-success">Delivered</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
