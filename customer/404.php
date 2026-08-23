<?php
$pageTitle = 'Page Not Found | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="page-404">
    <div>
        <div class="ghost-box"><i class="bi bi-bag-x"></i></div>
        <h1 class="display-5 fw-bold">Page Not Found</h1>
        <p class="text-muted mt-3 mb-4">The page you are looking for might have been moved, deleted, or never existed.</p>
        <a href="index.php" class="btn btn-success">Back to Home</a>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
