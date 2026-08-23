<?php
$pageTitle = 'Offers | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="container py-4">
    <div class="page-hero">
        <div class="breadcrumb">Home / Offers</div>
        <h1 class="section-title mb-1">Fresh offers & deals</h1>
        <div class="section-subtitle mb-0">Save big on everyday essentials</div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="deal-banner">
                <div class="deal-content">
                    <span class="hero-badge bg-white text-success">Top offer</span>
                    <h2 class="mt-3">Weekend grocery bonanza</h2>
                    <p class="text-white-50 mb-3">Flat 30% off on fruits, dairy and bakery essentials.</p>
                    <a href="products.php" class="btn btn-light fw-bold">Shop now</a>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="section-card h-100">
                <h3 class="mb-3">Available offers</h3>
                <ul class="summary-list">
                    <li><span>FRESH10</span><strong>10% off</strong></li>
                    <li><span>GROCERY20</span><strong>₹20 off</strong></li>
                    <li><span>DELIVERFREE</span><strong>Free delivery</strong></li>
                    <li><span>MEALBOOST</span><strong>Buy 2, save 15%</strong></li>
                </ul>
                <a href="coupons.php" class="btn btn-success mt-3">View coupons</a>
            </div>
        </div>
    </div>

    <div class="section-shell px-0">
        <div class="row g-4">
            <?php foreach ($dealProducts as $deal): ?>
                <div class="col-md-4">
                    <div class="section-card h-100">
                        <span class="badge bg-success-subtle text-success mb-3"><?php echo $deal['badge']; ?></span>
                        <h4><?php echo $deal['name']; ?></h4>
                        <div class="fs-3 fw-bold text-success">₹<?php echo $deal['price']; ?></div>
                        <div class="text-muted">Original: ₹<?php echo $deal['oldPrice']; ?></div>
                        <a href="products.php" class="btn btn-outline-success mt-3">Grab deal</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
