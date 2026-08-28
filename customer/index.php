<?php
$pageTitle = 'Home | QuickCart';
require '../config/database.php';
require '../config/auth.php';
require 'includes/header.php';

try {
    // Get categories
    $stmt = $pdo->prepare("SELECT id, name, image, description FROM categories WHERE status = 'active' ORDER BY display_order LIMIT 10");
    $stmt->execute();
    $categories = $stmt->fetchAll();
    
    // Get featured products
    $stmt = $pdo->prepare("SELECT id, name, brand, mrp, selling_price, discount, image FROM products WHERE status = 'active' AND featured = 1 ORDER BY created_at DESC LIMIT 8");
    $stmt->execute();
    $products = $stmt->fetchAll();
    
    // Get featured banners
    $stmt = $pdo->prepare("SELECT id, title, subtitle, image, cta_text, cta_link FROM banners WHERE status = 'active' ORDER BY display_order LIMIT 1");
    $stmt->execute();
    $banner = $stmt->fetch();
    
    // Get active offers
    $stmt = $pdo->prepare("SELECT id, title, discount, image FROM offers WHERE status = 'active' AND end_date > NOW() ORDER BY end_date LIMIT 3");
    $stmt->execute();
    $offers = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log('Database error on home page: ' . $e->getMessage());
    $categories = [];
    $products = [];
    $banner = [];
    $offers = [];
}

$featuredBanner = $banner ?? ['title' => 'Fresh groceries delivered in 15 minutes', 'subtitle' => 'Get fresh produce and essentials in minutes', 'cta' => 'Shop Now'];
?>

<section class="hero-section">
    <div class="container">
        <div class="hero-card">
            <div class="row g-0 align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <span class="hero-badge"><i class="bi bi-bolt"></i> Fresh delivery in 15 mins</span>
                        <h1>Everything you need, right at your door.</h1>
                        <p><?php echo htmlspecialchars($featuredBanner['subtitle'] ?? ''); ?></p>
                        <div class="hero-actions">
                            <a href="products.php" class="btn primary-btn">Shop Now</a>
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
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <a href="products.php?category_id=<?php echo $category['id']; ?>" class="category-card">
                            <div class="category-icon">📦</div>
                            <div>
                                <h6><?php echo htmlspecialchars($category['name']); ?></h6>
                                <p><?php echo htmlspecialchars(substr($category['description'] ?? '', 0, 30)); ?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12"><p class="text-muted">No categories available</p></div>
            <?php endif; ?>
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
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="product-card">
                            <div class="product-image-wrap">
                                <button class="wishlist-btn" type="button" data-product-id="<?php echo $product['id']; ?>" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                                <img src="<?php echo htmlspecialchars($product['image'] ?? 'https://via.placeholder.com/300'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            </div>
                            <div class="product-card-body">
                                <div class="meta-row">
                                    <span><?php echo htmlspecialchars($product['brand'] ?? 'Brand'); ?></span>
                                    <span class="rating-badge"><i class="bi bi-star-fill"></i> 4.5</span>
                                </div>
                                <h5><a href="product-details.php?id=<?php echo $product['id']; ?>" class="text-dark"><?php echo htmlspecialchars($product['name']); ?></a></h5>
                                <div class="price-row">
                                    <span class="mrp">₹<?php echo number_format($product['mrp'], 2); ?></span>
                                    <span class="price">₹<?php echo number_format($product['selling_price'], 2); ?></span>
                                    <span class="discount-pill"><?php echo intval($product['discount']); ?>% off</span>
                                </div>
                                <div class="card-actions">
                                    <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-success">Details</a>
                                    <button class="btn btn-success" type="button" data-add-cart="<?php echo $product['id']; ?>">Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12"><p class="text-muted">No products available</p></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if (!empty($offers)): ?>
<section class="section-shell">
    <div class="container">
        <div class="deal-banner">
            <div class="deal-content">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <span class="hero-badge bg-white text-success">Active Offers</span>
                        <h2 class="mt-3 mb-1">Special deals just for you</h2>
                        <p class="mb-0 text-white-50">Limited time offers on your favorite products.</p>
                    </div>
                    <a href="offers.php" class="btn btn-light fw-bold">Explore all deals</a>
                </div>
                <div class="deal-card-grid">
                    <?php foreach ($offers as $offer): ?>
                        <div class="deal-product">
                            <span class="tag">Save <?php echo intval($offer['discount']); ?>%</span>
                            <h6><?php echo htmlspecialchars($offer['title']); ?></h6>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
