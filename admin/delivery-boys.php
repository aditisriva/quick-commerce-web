<?php
$pageTitle = 'Delivery Boys';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Delivery Boys</h1>
        <p class="page-subtitle">Manage riders, routes, and dispatch performance.</p>
    </div>
    <button class="btn btn-admin-primary"><i class="bi bi-plus-lg me-2"></i>Add Rider</button>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Active Riders</div><h3 class="stat-value">218</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">On Duty</div><h3 class="stat-value">186</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Avg. Delivery</div><h3 class="stat-value">18 min</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Ratings</div><h3 class="stat-value">4.8/5</h3></div></div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Name</th><th>Phone</th><th>Assigned Orders</th><th>Area</th><th>Rating</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <tr><td>Ravi Kumar</td><td>+91 98980 12345</td><td>14</td><td>Noida Sector 62</td><td>4.9</td><td><span class="badge-status badge-success">On Duty</span></td><td><button class="btn btn-admin-outline btn-sm">View</button></td></tr>
                <tr><td>Deepak Singh</td><td>+91 98950 77775</td><td>9</td><td>Greater Noida</td><td>4.7</td><td><span class="badge-status badge-warning">Break</span></td><td><button class="btn btn-admin-outline btn-sm">View</button></td></tr>
                <tr><td>Rakesh Yadav</td><td>+91 98220 89321</td><td>11</td><td>Delhi East</td><td>4.8</td><td><span class="badge-status badge-success">On Duty</span></td><td><button class="btn btn-admin-outline btn-sm">View</button></td></tr>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
