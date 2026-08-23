<?php
$pageTitle = 'Confirmation';
include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h3>Delivery confirmation</h3>
                    <span class="status-badge status-out">Out for delivery</span>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">OTP from customer</label>
                    <div class="otp-boxes">
                        <input type="text" maxlength="1" value="4">
                        <input type="text" maxlength="1" value="8">
                        <input type="text" maxlength="1" value="1">
                        <input type="text" maxlength="1" value="2">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Proof of delivery</label>
                    <div class="upload-box">
                        <div>
                            <i class="bi bi-camera fs-1 d-block mb-2"></i>
                            <div>Upload a delivery photo</div>
                        </div>
                    </div>
                </div>

                <div class="action-row">
                    <a href="success.php" class="btn-accept">Complete delivery</a>
                    <button class="btn-secondary" type="button">Report issue</button>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h4>Customer details</h4>
                </div>
                <div class="customer-card">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80" alt="Customer photo">
                    <div>
                        <div class="fw-bold fs-5">Neha Kapoor</div>
                        <div class="text-muted">+91 98171 88220</div>
                    </div>
                </div>
                <div class="address-block mt-3">
                    <div class="fw-bold mb-2">Delivery notes</div>
                    <div class="text-muted">Please ring the bell and leave the parcel near the main gate.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
