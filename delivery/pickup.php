<?php
$pageTitle = 'Pickup';
include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h3>Store pickup</h3>
                    <span class="status-badge status-accepted">Accepted</span>
                </div>

                <div class="address-block">
                    <div class="fw-bold mb-2">Pickup location</div>
                    <div class="text-muted">Fresh Basket Retail Hub, Sector 62, Noida</div>
                    <div class="mt-2 small text-muted">Store contact: +91 98121 77009</div>
                </div>

                <div class="mt-4">
                    <div class="fw-bold mb-3">Items to collect</div>
                    <div class="product-list">
                        <?php foreach ($pickupItems as $item): ?>
                            <div class="product-item">
                                <div class="product-main">
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="checkbox" <?php echo $item['checked'] ? 'checked' : ''; ?>>
                                    </div>
                                    <div>
                                        <div class="fw-semibold"><?php echo $item['name']; ?></div>
                                        <small class="text-muted">Qty: <?php echo $item['qty']; ?></small>
                                    </div>
                                </div>
                                <span class="text-muted"><?php echo $item['checked'] ? 'Ready' : 'Pending'; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="action-row mt-4">
                    <a href="active-delivery.php" class="btn-accept">Confirm pickup</a>
                    <button class="btn-secondary" type="button">Scan QR</button>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h4>Pickup check</h4>
                </div>
                <div class="upload-box">
                    <div>
                        <i class="bi bi-upc-scan fs-1 d-block mb-2"></i>
                        <div>Scan parcel barcode</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
