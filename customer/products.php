<?php
$pageTitle = 'Products | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="container py-4">
    <div class="page-hero">
        <div class="breadcrumb">Home / Products / Grocery essentials</div>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 class="section-title mb-1">Fresh groceries & daily essentials</h1>
                <div class="section-subtitle mb-0">Showing 16 products</div>
            </div>
            <form class="d-flex align-items-center gap-2 flex-wrap">
                <input type="search" class="form-control" placeholder="Search products" style="max-width: 280px;">
            </form>
        </div>
    </div>

    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="content-panel filter-sidebar">
                <div class="filter-block">
                    <h6>Categories</h6>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="cat1" checked>
                        <label class="form-check-label" for="cat1">Fruits & Vegetables</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="cat2">
                        <label class="form-check-label" for="cat2">Dairy & Bread</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="cat3">
                        <label class="form-check-label" for="cat3">Snacks</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="cat4">
                        <label class="form-check-label" for="cat4">Beverages</label>
                    </div>
                </div>

                <div class="filter-block">
                    <h6>Price range</h6>
                    <div class="range-price">
                        <input type="text" class="form-control" value="₹50" aria-label="min price">
                        <input type="text" class="form-control" value="₹500" aria-label="max price">
                    </div>
                </div>

                <div class="filter-block">
                    <h6>Brand</h6>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="brand1" checked>
                        <label class="form-check-label" for="brand1">FreshHarvest</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="brand2">
                        <label class="form-check-label" for="brand2">NatureNest</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="brand3">
                        <label class="form-check-label" for="brand3">PureDairy</label>
                    </div>
                </div>

                <div class="filter-block">
                    <h6>Rating</h6>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="rating" id="r4" checked>
                        <label class="form-check-label" for="r4">4★ & above</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="rating" id="r3">
                        <label class="form-check-label" for="r3">3★ & above</label>
                    </div>
                </div>

                <div class="filter-block">
                    <h6>Availability</h6>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="stock1" checked>
                        <label class="form-check-label" for="stock1">In stock</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="stock2">
                        <label class="form-check-label" for="stock2">Out of stock</label>
                    </div>
                </div>
            </div>
        </aside>

        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small">Sort by:</span>
                    <select class="sort-select" aria-label="Sort products">
                        <option>Popularity</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Newest</option>
                    </select>
                </div>
                <div class="text-muted small">16 products</div>
            </div>

            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                    <div class="col-xl-4 col-md-6">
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
                                    <button class="btn btn-outline-success" type="button" onclick="window.location.href='product-details.php?id=<?php echo $product['id']; ?>'">Details</button>
                                    <button class="btn btn-success" type="button" data-add-cart>Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="pagination-wrap">
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
