<?php
$pageTitle = 'Notifications';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Notifications</h1>
        <p class="page-subtitle">Broadcast app alerts, order updates, and campaign notifications.</p>
    </div>
    <button class="btn btn-admin-primary"><i class="bi bi-plus-lg me-2"></i>New Notification</button>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Title</th><th>Audience</th><th>Sent</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <tr><td>Weekend deal: 25% off essentials</td><td>All Customers</td><td>12 Aug 2026</td><td><span class="badge-status badge-success">Sent</span></td><td><button class="icon-btn"><i class="bi bi-pencil"></i></button></td></tr>
                <tr><td>Your order has been packed</td><td>Segment: Active Users</td><td>18 Aug 2026</td><td><span class="badge-status badge-success">Sent</span></td><td><button class="icon-btn"><i class="bi bi-pencil"></i></button></td></tr>
                <tr><td>Hey! New combo packs available</td><td>VIP Members</td><td>05 Sep 2026</td><td><span class="badge-status badge-warning">Scheduled</span></td><td><button class="icon-btn"><i class="bi bi-pencil"></i></button></td></tr>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
