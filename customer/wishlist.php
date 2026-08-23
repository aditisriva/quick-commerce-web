<?php
$pageTitle = 'Wishlist | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="container py-4">
    <div class="page-hero">
        <div class="breadcrumb">Profile / Wishlist</div>
        <h1 class="section-title mb-1">My wishlist</h1>
        <div class="section-subtitle mb-0">Your saved grocery favourites</div>
    </div>

    <div class="row g-4">
        <?php foreach (array_slice($products, 0, 4) as $product): ?>
            <div class="col-xl-3 col-md-6">
                <div class="product-card">
                    <div class="product-image-wrap">
                        <button class="wishlist-btn" type="button" aria-label="Remove wishlist"><i class="bi bi-heart-fill"></i></button>
                        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    </div>
                    <div class="product-card-body">
                        <div class="meta-row">
                            <span><?php echo $product['brand']; ?></span>
                            <span class="rating-badge"><i class="bi bi-star-fill"></i> <?php echo $product['rating']; ?></span>
                        </div>
                        <h5><?php echo $product['name']; ?></h5>
                        <div class="meta-row mt-2"><span><?php echo $product['quantity']; ?></span><span>Saved</span></div>
                        <div class="price-row">
                            <span class="mrp">₹<?php echo $product['mrp']; ?></span>
                            <span class="price">₹<?php echo $product['price']; ?></span>
                            <span class="discount-pill"><?php echo $product['discount']; ?>% off</span>
                        </div>
                        <div class="card-actions">
                            <button class="btn btn-success" type="button" data-add-cart>Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="empty-state mt-4" style="display:none;">
        <i class="bi bi-heart"></i>
        <h4 class="mt-3">Your wishlist is empty</h4>
        <p class="text-muted mb-0">Save products you love and revisit them anytime.</p>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
