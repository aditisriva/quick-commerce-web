<?php
$pageTitle = 'Page Not Found';
include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="empty-state">
        <div style="font-size:4rem; color: var(--delivery-primary-dark);">404</div>
        <h3 class="fw-bold mt-3">This page is unavailable</h3>
        <p class="mb-4">The link you followed may be broken or no longer exists.</p>
        <a href="dashboard.php" class="btn btn-delivery-primary">Return to dashboard</a>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
