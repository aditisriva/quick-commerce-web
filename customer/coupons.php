<?php
$pageTitle = 'Coupons | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="container py-4">
    <div class="page-hero">
        <div class="breadcrumb">Profile / Coupons</div>
        <h1 class="section-title mb-1">Available coupons</h1>
        <div class="section-subtitle mb-0">Unlock extra savings on your next order</div>
    </div>

    <div class="row g-4">
        <?php foreach ($coupons as $coupon): ?>
            <div class="col-lg-4 col-md-6">
                <div class="section-card h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-success-subtle text-success"><?php echo $coupon['code']; ?></span>
                        <span class="text-muted small"><?php echo $coupon['expiry']; ?></span>
                    </div>
                    <h4 class="fw-bold"><?php echo $coupon['name']; ?></h4>
                    <div class="fs-4 fw-bold text-success mt-2"><?php echo $coupon['discount']; ?></div>
                    <ul class="summary-list mt-3 mb-3">
                        <li><span>Minimum order</span><strong><?php echo $coupon['minOrder']; ?></strong></li>
                        <li><span>Maximum discount</span><strong><?php echo $coupon['maxDiscount']; ?></strong></li>
                        <li><span>Terms</span><strong><?php echo $coupon['terms']; ?></strong></li>
                    </ul>
                    <button class="btn btn-success w-100" type="button">Apply</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="section-card mt-5">
        <h3 class="section-title mb-3">Expired coupons</h3>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="alert alert-light border rounded-4 mb-0">
                    <div class="fw-bold">WELCOME25</div>
                    <div class="small text-muted">Expired on 12 Aug 2026</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert alert-light border rounded-4 mb-0">
                    <div class="fw-bold">FREESHIP</div>
                    <div class="small text-muted">Expired on 10 Aug 2026</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
