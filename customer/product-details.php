<?php
$pageTitle = 'Product Details | QuickCart';
require '../config/database.php';
$productId = isset($_GET['id']) ? (int) $_GET['id'] : 1;
$product = $products[$productId - 1] ?? $products[0];
require 'includes/header.php';
?>

<div class="container py-4">
    <div class="breadcrumb">Home / Products / Fruits & Vegetables / <?php echo $product['name']; ?></div>

    <div class="product-detail-card">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="detail-image-main">
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                </div>
                <div class="thumb-grid">
                    <img src="<?php echo $product['image']; ?>" alt="thumb 1" class="active">
                    <img src="https://images.unsplash.com/photo-1550258987-190a2d41a8ba?auto=format&fit=crop&w=900&q=80" alt="thumb 2">
                    <img src="https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=900&q=80" alt="thumb 3">
                    <img src="https://images.unsplash.com/photo-1597362925123-77861d3fbac7?auto=format&fit=crop&w=900&q=80" alt="thumb 4">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="product-detail-body">
                    <div class="detail-meta">
                        <span class="badge bg-light text-success"><?php echo $product['brand']; ?></span>
                        <span class="rating-badge"><i class="bi bi-star-fill"></i> <?php echo $product['rating']; ?> (<?php echo $product['reviews']; ?> reviews)</span>
                    </div>
                    <h1><?php echo $product['name']; ?></h1>
                    <div class="detail-meta">
                        <span><?php echo $product['quantity']; ?></span>
                        <span>Free delivery over ₹499</span>
                    </div>

                    <div class="detail-price">
                        <span class="selling">₹<?php echo $product['price']; ?></span>
                        <span class="mrp">₹<?php echo $product['mrp']; ?></span>
                        <span class="discount-pill"><?php echo $product['discount']; ?>% off</span>
                    </div>

                    <div class="mb-3">
                        <div class="small fw-semibold text-muted mb-2">Choose variant</div>
                        <div class="variant-pills">
                            <span class="variant-pill active">500 g</span>
                            <span class="variant-pill">1 kg</span>
                            <span class="variant-pill">2 kg</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="small fw-semibold text-muted mb-2">Quantity</div>
                        <div class="quantity-box">
                            <button class="qty-btn" type="button" data-qty-adjust=".qty-value" data-step="minus">−</button>
                            <span class="qty-value">1</span>
                            <button class="qty-btn" type="button" data-qty-adjust=".qty-value" data-step="plus">+</button>
                        </div>
                    </div>

                    <div class="action-row">
                        <button class="btn btn-success long-btn" type="button" data-add-cart>Add to Cart</button>
                        <a href="cart.php" class="btn btn-outline-success long-btn">Buy Now</a>
                        <button class="btn btn-light long-btn" type="button"><i class="bi bi-heart me-2"></i>Wishlist</button>
                    </div>

                    <div class="info-list">
                        <div class="info-item"><i class="bi bi-truck"></i> Delivery by today, 6:30 PM</div>
                        <div class="info-item"><i class="bi bi-shield-check"></i> 100% safe & hygienic</div>
                        <div class="info-item"><i class="bi bi-arrow-repeat"></i> Easy returns within 7 days</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="section-card">
                <h3 class="section-title mb-3">Description</h3>
                <p class="text-muted mb-3"><?php echo $product['name']; ?> is sourced from trusted farms and handpicked to ensure freshness, taste, and nutrition. It is packed with care and delivered quickly to keep its quality intact.</p>
                <ul class="feature-list">
                    <li>Farm-fresh and handpicked</li>
                    <li>No artificial preservatives</li>
                    <li>Rich in vitamins and nutrients</li>
                    <li>Quality checked before dispatch</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="section-card">
                <h3 class="section-title mb-3">Key features</h3>
                <ul class="feature-list">
                    <li>Storage friendly and long-lasting</li>
                    <li>Freshly packed for quality assurance</li>
                    <li>Suitable for everyday meals</li>
                    <li>Easy to prepare and consume</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="section-card">
                <h3 class="section-title mb-3">Specifications</h3>
                <ul class="spec-list">
                    <li><strong>Category:</strong> Fruits & Vegetables</li>
                    <li><strong>Origin:</strong> Fresh local harvest</li>
                    <li><strong>Net weight:</strong> <?php echo $product['quantity']; ?></li>
                    <li><strong>Packaging:</strong> Eco-friendly and recyclable</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="section-card">
                <h3 class="section-title mb-3">Ingredients</h3>
                <ul class="spec-list">
                    <li>100% natural produce</li>
                    <li>Freshly cleaned and sorted</li>
                    <li>Free from synthetic coatings</li>
                    <li>Ready to use in meals and snacks</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="section-card mt-4">
        <h3 class="section-title mb-3">Reviews & Ratings</h3>
        <div class="review-item mb-3">
            <div class="review-head">
                <strong>Riya S.</strong>
                <span class="rating-badge"><i class="bi bi-star-fill"></i> 5.0</span>
            </div>
            <p class="text-muted mb-0">Fresh, juicy and well packed. The quality is very good and the delivery was super fast.</p>
        </div>
        <div class="review-item mb-3">
            <div class="review-head">
                <strong>Harsh P.</strong>
                <span class="rating-badge"><i class="bi bi-star-fill"></i> 4.7</span>
            </div>
            <p class="text-muted mb-0">The product arrived in perfect condition. Will order again for weekly groceries.</p>
        </div>
    </div>

    <div class="section-shell px-0">
        <div class="container px-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="section-title">Related products</h2>
                    <div class="section-subtitle">Recommended for you</div>
                </div>
            </div>
            <div class="row g-4">
                <?php foreach (array_slice($products, 2, 4) as $related): ?>
                    <div class="col-xl-3 col-md-6">
                        <div class="product-card">
                            <div class="product-image-wrap">
                                <button class="wishlist-btn" type="button" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                                <img src="<?php echo $related['image']; ?>" alt="<?php echo $related['name']; ?>">
                            </div>
                            <div class="product-card-body">
                                <div class="meta-row">
                                    <span><?php echo $related['brand']; ?></span>
                                    <span class="rating-badge"><i class="bi bi-star-fill"></i> <?php echo $related['rating']; ?></span>
                                </div>
                                <h5><a href="product-details.php?id=<?php echo $related['id']; ?>" class="text-dark"><?php echo $related['name']; ?></a></h5>
                                <div class="price-row">
                                    <span class="mrp">₹<?php echo $related['mrp']; ?></span>
                                    <span class="price">₹<?php echo $related['price']; ?></span>
                                </div>
                                <div class="card-actions">
                                    <button class="btn btn-success" type="button" data-add-cart>Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
