<?php
$pageTitle = 'Cart | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="container cart-wrap py-4">
    <div class="page-hero">
        <div class="breadcrumb">Home / Cart</div>
        <h1 class="section-title mb-1">Your cart</h1>
        <div class="section-subtitle mb-0">3 items in your basket</div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="cart-item">
                <img src="https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&w=900&q=80" alt="Apples">
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                        <div>
                            <div class="title">Red Apples</div>
                            <div class="text-muted small">FreshHarvest • 1 kg</div>
                        </div>
                        <div class="fw-bold text-success">₹129</div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                        <div class="quantity-box">
                            <button class="qty-btn" type="button" data-qty-adjust=".qty-value-1" data-step="minus">−</button>
                            <span class="qty-value qty-value-1">1</span>
                            <button class="qty-btn" type="button" data-qty-adjust=".qty-value-1" data-step="plus">+</button>
                        </div>
                        <div class="card-inline-actions">
                            <button class="btn btn-sm btn-outline-secondary" type="button">Save for later</button>
                            <button class="btn btn-sm btn-outline-danger" type="button">Remove</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cart-item">
                <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=900&q=80" alt="Milk">
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                        <div>
                            <div class="title">Whole Milk</div>
                            <div class="text-muted small">PureDairy • 1 litre</div>
                        </div>
                        <div class="fw-bold text-success">₹59</div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                        <div class="quantity-box">
                            <button class="qty-btn" type="button" data-qty-adjust=".qty-value-2" data-step="minus">−</button>
                            <span class="qty-value qty-value-2">2</span>
                            <button class="qty-btn" type="button" data-qty-adjust=".qty-value-2" data-step="plus">+</button>
                        </div>
                        <div class="card-inline-actions">
                            <button class="btn btn-sm btn-outline-secondary" type="button">Save for later</button>
                            <button class="btn btn-sm btn-outline-danger" type="button">Remove</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cart-item">
                <img src="https://images.unsplash.com/photo-1588712936301-1c48d12b2e15?auto=format&fit=crop&w=900&q=80" alt="Chips">
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                        <div>
                            <div class="title">Classic Potato Chips</div>
                            <div class="text-muted small">CrunchCo • 150 g</div>
                        </div>
                        <div class="fw-bold text-success">₹52</div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                        <div class="quantity-box">
                            <button class="qty-btn" type="button" data-qty-adjust=".qty-value-3" data-step="minus">−</button>
                            <span class="qty-value qty-value-3">1</span>
                            <button class="qty-btn" type="button" data-qty-adjust=".qty-value-3" data-step="plus">+</button>
                        </div>
                        <div class="card-inline-actions">
                            <button class="btn btn-sm btn-outline-secondary" type="button">Save for later</button>
                            <button class="btn btn-sm btn-outline-danger" type="button">Remove</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="summary-card">
                <h4 class="mb-3">Order summary</h4>
                <ul class="summary-list">
                    <li><span>Item total</span><strong>₹240</strong></li>
                    <li><span>Discount</span><strong>-₹42</strong></li>
                    <li><span>Delivery charge</span><strong>₹20</strong></li>
                    <li><span>Taxes</span><strong>₹18</strong></li>
                    <li><span>Coupon discount</span><strong>-₹20</strong></li>
                </ul>
                <hr>
                <div class="d-flex justify-content-between align-items-center fw-bold fs-5">
                    <span>Grand total</span>
                    <span class="text-success">₹216</span>
                </div>

                <div class="coupon-box">
                    <input type="text" value="FRESH10" aria-label="Coupon code">
                    <button class="btn btn-outline-success" type="button">Apply</button>
                </div>

                <a href="checkout.php" class="btn btn-success w-100 mt-2">Proceed to Checkout</a>
            </div>

            <div class="section-card mt-4">
                <h5 class="mb-3">Frequently bought together</h5>
                <div class="product-card mb-3">
                    <div class="product-image-wrap">
                        <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80" alt="Bread">
                    </div>
                    <div class="product-card-body">
                        <h5>Brown Bread</h5>
                        <div class="price-row">
                            <span class="mrp">₹90</span>
                            <span class="price">₹69</span>
                        </div>
                        <button type="button" class="btn btn-sm btn-success w-100 mt-2" data-add-cart>Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
