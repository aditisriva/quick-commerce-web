<?php
$pageTitle = 'Page Not Found';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="not-found-box">
    <div class="not-found-code">404</div>
    <h1>Page not found</h1>
    <p>The resource you are trying to access is unavailable or has been moved.</p>
    <a href="dashboard.php" class="btn btn-admin-primary">Back to Dashboard</a>
</div>
<?php include 'includes/admin-footer.php'; ?>
