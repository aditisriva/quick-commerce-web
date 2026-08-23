<?php
$pageTitle = 'Order Details | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="container py-4">
    <div class="page-hero">
        <div class="breadcrumb">My Orders / Order Details</div>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 class="section-title mb-1">Order #QK10482</h1>
                <div class="section-subtitle mb-0">Placed on 23 Aug 2026</div>
            </div>
            <span class="status-pill">Out for delivery</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="section-card">
                <h4 class="mb-3">Order summary</h4>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Red Apples</td>
                                <td>1</td>
                                <td>₹129</td>
                                <td>₹129</td>
                            </tr>
                            <tr>
                                <td>Whole Milk</td>
                                <td>2</td>
                                <td>₹59</td>
                                <td>₹118</td>
                            </tr>
                            <tr>
                                <td>Potato Chips</td>
                                <td>1</td>
                                <td>₹52</td>
                                <td>₹52</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <hr>
                <ul class="summary-list">
                    <li><span>Subtotal</span><strong>₹299</strong></li>
                    <li><span>Discount</span><strong>-₹42</strong></li>
                    <li><span>Delivery charge</span><strong>₹20</strong></li>
                    <li><span>Taxes</span><strong>₹18</strong></li>
                    <li><span>Total</span><strong>₹295</strong></li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="section-card">
                <h4 class="mb-3">Delivery information</h4>
                <p class="mb-1"><strong>Customer:</strong> Aditi Srivastava</p>
                <p class="mb-1"><strong>Address:</strong> Flat 402, Green Valley Apartments, Sector 18, Noida</p>
                <p class="mb-0"><strong>Phone:</strong> +91 98765 43210</p>
            </div>

            <div class="section-card mt-4">
                <h4 class="mb-3">Payment information</h4>
                <p class="mb-1"><strong>Payment method:</strong> UPI</p>
                <p class="mb-0"><strong>Payment status:</strong> Paid</p>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="track-order.php" class="btn btn-success">Track Order</a>
                <button class="btn btn-outline-success" type="button">Reorder</button>
                <button class="btn btn-light" type="button">Download Invoice</button>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
