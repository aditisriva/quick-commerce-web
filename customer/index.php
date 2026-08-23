<?php
$pageTitle = 'Home | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <div class="hero-card">
            <div class="row g-0 align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <span class="hero-badge"><i class="bi bi-bolt"></i> Fresh delivery in 15 mins</span>
                        <h1>Everything you need, right at your door.</h1>
                        <p><?php echo $featuredBanner['subtitle']; ?></p>
                        <div class="hero-actions">
                            <a href="products.php" class="btn primary-btn"><?php echo $featuredBanner['cta']; ?></a>
                            <a href="offers.php" class="btn secondary-btn">View Deals</a>
                        </div>
                        <div class="d-flex gap-4 mt-4 flex-wrap">
                            <div>
                                <strong class="d-block fs-4">2k+</strong>
                                <span class="text-muted">Daily orders</span>
                            </div>
                            <div>
                                <strong class="d-block fs-4">4.8/5</strong>
                                <span class="text-muted">Customer rating</span>
                            </div>
                            <div>
                                <strong class="d-block fs-4">15 min</strong>
                                <span class="text-muted">Avg. delivery</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-visual">
                        <div class="product-illustration">
                            <div class="paper-badge badge-1">₹199 only</div>
                            <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1200&q=80" alt="Fresh grocery basket" />
                            <div class="paper-badge badge-2">Free delivery</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-shell">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="section-title">Shop by category</h2>
                <div class="section-subtitle">Browse essentials by your daily needs</div>
            </div>
            <a href="products.php" class="btn btn-link text-success fw-bold p-0">See all</a>
        </div>
        <div class="row g-3">
            <?php foreach ($categories as $category): ?>
                <div class="col-xl-2 col-md-4 col-sm-6">
                    <a href="products.php" class="category-card">
                        <div class="category-icon"><?php echo $category['icon']; ?></div>
                        <div>
                            <h6><?php echo $category['name']; ?></h6>
                            <p><?php echo $category['subtitle']; ?></p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-shell">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="section-title">Popular products</h2>
                <div class="section-subtitle">Loved by households across the city</div>
            </div>
            <a href="products.php" class="btn btn-link text-success fw-bold p-0">View more</a>
        </div>
        <div class="row g-4">
            <?php foreach (array_slice($products, 0, 8) as $product): ?>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="product-card">
                        <div class="product-image-wrap">
                            <button class="wishlist-btn" type="button" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                        </div>
                        <div class="product-card-body">
                            <div class="meta-row">
                                <span><?php echo $product['brand']; ?></span>
                                <span class="rating-badge"><i class="bi bi-star-fill"></i> <?php echo $product['rating']; ?></span>
                            </div>
                            <h5><a href="product-details.php?id=<?php echo $product['id']; ?>" class="text-dark"><?php echo $product['name']; ?></a></h5>
                            <div class="meta-row mt-2">
                                <span><?php echo $product['quantity']; ?></span>
                                <span><?php echo $product['reviews']; ?> reviews</span>
                            </div>
                            <div class="price-row">
                                <span class="mrp">₹<?php echo $product['mrp']; ?></span>
                                <span class="price">₹<?php echo $product['price']; ?></span>
                                <span class="discount-pill"><?php echo $product['discount']; ?>% off</span>
                            </div>
                            <div class="card-actions">
                                <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-success">Details</a>
                                <button class="btn btn-success" type="button" data-add-cart>Add</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-shell">
    <div class="container">
        <div class="deal-banner">
            <div class="deal-content">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <span class="hero-badge bg-white text-success">Deals of the day</span>
                        <h2 class="mt-3 mb-1">Save more with smart grocery combos</h2>
                        <p class="mb-0 text-white-50">Fresh ingredients and essential household bundles at special pricing.</p>
                    </div>
                    <a href="products.php" class="btn btn-light fw-bold">Explore all deals</a>
                </div>
                <div class="deal-card-grid">
                    <?php foreach ($dealProducts as $deal): ?>
                        <div class="deal-product">
                            <span class="tag"><?php echo $deal['badge']; ?></span>
                            <h6><?php echo $deal['name']; ?></h6>
                            <div>
                                <span class="price">₹<?php echo $deal['price']; ?></span>
                                <span class="old-price">₹<?php echo $deal['oldPrice']; ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-shell">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="section-title">Best sellers</h2>
                <div class="section-subtitle">Fast-moving favorites this week</div>
            </div>
            <a href="products.php" class="btn btn-link text-success fw-bold p-0">Shop now</a>
        </div>
        <div class="row g-4">
            <?php foreach (array_slice($products, 4, 4) as $product): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image-wrap">
                            <button class="wishlist-btn" type="button" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                        </div>
                        <div class="product-card-body">
                            <div class="meta-row">
                                <span><?php echo $product['brand']; ?></span>
                                <span class="rating-badge"><i class="bi bi-star-fill"></i> <?php echo $product['rating']; ?></span>
                            </div>
                            <h5><a href="product-details.php?id=<?php echo $product['id']; ?>" class="text-dark"><?php echo $product['name']; ?></a></h5>
                            <div class="meta-row mt-2">
                                <span><?php echo $product['quantity']; ?></span>
                                <span>Popular</span>
                            </div>
                            <div class="price-row">
                                <span class="mrp">₹<?php echo $product['mrp']; ?></span>
                                <span class="price">₹<?php echo $product['price']; ?></span>
                            </div>
                            <div class="card-actions">
                                <button class="btn btn-success" type="button" data-add-cart>Add to cart</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-shell">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="section-title">Frequently bought together</h2>
                <div class="section-subtitle">Curated combinations for convenient shopping</div>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach (array_slice($products, 8, 4) as $product): ?>
                <div class="col-xl-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image-wrap">
                            <button class="wishlist-btn" type="button" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                        </div>
                        <div class="product-card-body">
                            <div class="meta-row">
                                <span><?php echo $product['brand']; ?></span>
                                <span class="rating-badge"><i class="bi bi-star-fill"></i> <?php echo $product['rating']; ?></span>
                            </div>
                            <h5><a href="product-details.php?id=<?php echo $product['id']; ?>" class="text-dark"><?php echo $product['name']; ?></a></h5>
                            <div class="price-row">
                                <span class="mrp">₹<?php echo $product['mrp']; ?></span>
                                <span class="price">₹<?php echo $product['price']; ?></span>
                                <span class="discount-pill"><?php echo $product['discount']; ?>% off</span>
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
</section>

<section class="section-shell">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="promo-card" style="background-image:url('https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1200&q=80');">
                    <div class="promo-content">
                        <span class="badge rounded-pill bg-white text-success mb-2">Weekend offer</span>
                        <h4>Up to 30% off on fresh produce</h4>
                        <p class="mb-0">Taste the goodness of fresh, seasonal picks.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="promo-card" style="background-image:url('https://images.unsplash.com/photo-1563379091339-03246963d8a7?auto=format&fit=crop&w=1200&q=80');">
                    <div class="promo-content">
                        <span class="badge rounded-pill bg-white text-success mb-2">Instant snacks</span>
                        <h4>Hot deals on breakfast essentials</h4>
                        <p class="mb-0">Quick bites, dairy and breads delivered fast.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
