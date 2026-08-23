<?php
$pageTitle = 'Reviews';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Reviews</h1>
        <p class="page-subtitle">Moderate customer feedback and product ratings.</p>
    </div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Customer</th><th>Product</th><th>Rating</th><th>Review</th><th>Date</th><th>Status</th></tr>
            </thead>
            <tbody>
                <tr><td>Priya Sharma</td><td>Amul Milk</td><td>★★★★☆</td><td>Delivery was on time and product was fresh.</td><td>22 Aug 2026</td><td><span class="badge-status badge-success">Published</span></td></tr>
                <tr><td>Rohit Verma</td><td>Aashirvaad Atta</td><td>★★★★★</td><td>Very good quality. Packaging was nice.</td><td>20 Aug 2026</td><td><span class="badge-status badge-success">Published</span></td></tr>
                <tr><td>Neha Patel</td><td>Fresh Tomatoes</td><td>★★★☆☆</td><td>Good but quantity was less than expected.</td><td>18 Aug 2026</td><td><span class="badge-status badge-warning">Pending</span></td></tr>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
