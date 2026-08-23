<?php
$pageTitle = 'Banners';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Banners</h1>
        <p class="page-subtitle">Manage homepage hero and promotional banners.</p>
    </div>
    <button class="btn btn-admin-primary"><i class="bi bi-plus-lg me-2"></i>Add Banner</button>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="banner-card">
            <div class="banner-content">
                <span class="banner-tag">Fresh Deals</span>
                <h3>Farm Fresh Picks</h3>
                <p>Fresh vegetables and fruits delivered before 10 AM.</p>
                <button class="btn btn-light btn-sm">Edit</button>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="banner-card banner-alt">
            <div class="banner-content">
                <span class="banner-tag">Hot Sale</span>
                <h3>Save More Daily</h3>
                <p>Enjoy weekly offers and curated combo packs for the home.</p>
                <button class="btn btn-light btn-sm">Edit</button>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
