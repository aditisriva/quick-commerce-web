<?php
$pageTitle = 'Checkout | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="container py-4">
    <div class="page-hero">
        <div class="breadcrumb">Cart / Checkout</div>
        <h1 class="section-title mb-1">Checkout</h1>
        <div class="section-subtitle mb-0">Review your order and confirm delivery details</div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="checkout-card">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h4 class="mb-0">Delivery address</h4>
                    <button class="btn btn-sm btn-outline-success" type="button">Change address</button>
                </div>
                <div class="address-card">
                    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                        <div>
                            <div class="fw-bold mb-1">Home</div>
                            <div><strong><?php echo $deliveryAddress['name']; ?></strong></div>
                            <div class="text-muted mt-2"><?php echo $deliveryAddress['full']; ?></div>
                            <div class="text-muted mt-1"><?php echo $deliveryAddress['phone']; ?></div>
                        </div>
                        <span class="badge bg-success-subtle text-success">Default</span>
                    </div>
                </div>
                <button class="btn btn-light mt-3" type="button">Add new address</button>
            </div>

            <div class="checkout-card">
                <h4 class="mb-3">Delivery instructions</h4>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="deliveryInstruction" id="instruct1" checked>
                    <label class="form-check-label" for="instruct1">Leave at door</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="deliveryInstruction" id="instruct2">
                    <label class="form-check-label" for="instruct2">Call on arrival</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="deliveryInstruction" id="instruct3">
                    <label class="form-check-label" for="instruct3">Other instructions</label>
                </div>
            </div>

            <div class="checkout-card">
                <h4 class="mb-3">Delivery time</h4>
                <div class="d-flex gap-3 flex-wrap">
                    <button class="btn btn-success" type="button">ASAP</button>
                    <button class="btn btn-outline-success" type="button">Scheduled delivery</button>
                </div>
            </div>

            <div class="checkout-card">
                <h4 class="mb-3">Payment</h4>
                <div class="payment-option">
                    <input class="form-check-input mt-0" type="radio" name="paymentMethod" id="upi" checked>
                    <label class="form-check-label w-100" for="upi"><strong>UPI</strong><br><span class="text-muted small">Pay using any UPI app</span></label>
                </div>
                <div class="payment-option">
                    <input class="form-check-input mt-0" type="radio" name="paymentMethod" id="card">
                    <label class="form-check-label w-100" for="card"><strong>Credit / Debit Card</strong><br><span class="text-muted small">Visa, Mastercard, Rupay</span></label>
                </div>
                <div class="payment-option">
                    <input class="form-check-input mt-0" type="radio" name="paymentMethod" id="cod">
                    <label class="form-check-label w-100" for="cod"><strong>Cash on Delivery</strong><br><span class="text-muted small">Pay on delivery</span></label>
                </div>
                <div class="payment-option">
                    <input class="form-check-input mt-0" type="radio" name="paymentMethod" id="wallet">
                    <label class="form-check-label w-100" for="wallet"><strong>Wallet</strong><br><span class="text-muted small">Paytm, PhonePe or Amazon Pay</span></label>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="summary-card">
                <h4 class="mb-3">Order summary</h4>
                <ul class="summary-list">
                    <li><span>2 items</span><strong>₹240</strong></li>
                    <li><span>Subtotal</span><strong>₹240</strong></li>
                    <li><span>Discount</span><strong>-₹42</strong></li>
                    <li><span>Delivery fee</span><strong>₹20</strong></li>
                    <li><span>Tax</span><strong>₹18</strong></li>
                </ul>
                <hr>
                <div class="d-flex justify-content-between align-items-center fw-bold fs-5">
                    <span>Total</span>
                    <span class="text-success">₹236</span>
                </div>
                <a href="order-success.php" class="btn btn-success w-100 mt-3">Place Order</a>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
