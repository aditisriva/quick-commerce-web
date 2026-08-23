<?php
$pageTitle = 'Offers';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Offers</h1>
        <p class="page-subtitle">Highlight store deals and seasonal campaigns.</p>
    </div>
    <button class="btn btn-admin-primary"><i class="bi bi-plus-lg me-2"></i>Add Offer</button>
</div>

<div class="row g-3">
    <div class="col-md-6 col-xl-4">
        <div class="promo-card">
            <div class="promo-badge">Flash Sale</div>
            <h4>Weekend Grocery Bonanza</h4>
            <p>Save up to 30% across fruits, vegetables, and staples.</p>
            <button class="btn btn-admin-primary btn-sm">Edit</button>
        </div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="promo-card alt">
            <div class="promo-badge">Combo</div>
            <h4>Family Essentials Pack</h4>
            <p>Bundle pricing on daily essentials and household items.</p>
            <button class="btn btn-admin-primary btn-sm">Edit</button>
        </div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="promo-card accent">
            <div class="promo-badge">Member</div>
            <h4>Prime Member Day</h4>
            <p>Exclusive benefits and extra cashback for members.</p>
            <button class="btn btn-admin-primary btn-sm">Edit</button>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
