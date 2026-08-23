<?php
$pageTitle = 'Order Details';
include __DIR__ . '/includes/header.php';
$order = $deliveryOrders[0];
if (isset($_GET['id'])) {
    foreach ($deliveryOrders as $item) {
        if ($item['id'] === $_GET['id']) {
            $order = $item;
            break;
        }
    }
}
?>

<div class="delivery-section">
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h3>Order <?php echo $order['id']; ?></h3>
                    <span class="status-badge <?php echo $order['badgeClass']; ?>"><?php echo $order['status']; ?></span>
                </div>

                <div class="customer-card">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=300&q=80" alt="Customer avatar">
                    <div>
                        <div class="fw-bold fs-5"><?php echo $order['customer']; ?></div>
                        <div class="text-muted"><?php echo $order['phone']; ?></div>
                    </div>
                </div>

                <div class="progress-track">
                    <div class="progress-steps">
                        <div class="progress-step done">1</div>
                        <div class="progress-step active">2</div>
                        <div class="progress-step">3</div>
                        <div class="progress-step">4</div>
                    </div>
                    <div class="progress-labels">
                        <span>Accepted</span>
                        <span>Picked</span>
                        <span>On the way</span>
                        <span>Delivered</span>
                    </div>
                </div>

                <div class="address-block mt-4">
                    <div class="fw-bold mb-2">Delivery address</div>
                    <div class="text-muted"><?php echo $order['address']; ?></div>
                    <div class="mt-3">
                        <small class="text-muted d-block">Delivery instructions</small>
                        <strong>Call before reaching, building gate is on the left side.</strong>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="fw-bold mb-2">Order items</div>
                    <div class="product-list">
                        <div class="product-item">
                            <div class="product-main">
                                <img class="product-thumb" src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80" alt="Product">
                                <div>
                                    <div class="fw-semibold">Aashirvaad Atta 5kg</div>
                                    <small class="text-muted">Qty: 1</small>
                                </div>
                            </div>
                            <div class="fw-bold">₹265</div>
                        </div>
                        <div class="product-item">
                            <div class="product-main">
                                <img class="product-thumb" src="https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=200&q=80" alt="Product">
                                <div>
                                    <div class="fw-semibold">Fresh oranges</div>
                                    <small class="text-muted">Qty: 2</small>
                                </div>
                            </div>
                            <div class="fw-bold">₹180</div>
                        </div>
                        <div class="product-item">
                            <div class="product-main">
                                <img class="product-thumb" src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=200&q=80" alt="Product">
                                <div>
                                    <div class="fw-semibold">Vitamin C mix</div>
                                    <small class="text-muted">Qty: 1</small>
                                </div>
                            </div>
                            <div class="fw-bold">₹230</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-delivery p-3 p-md-4 mb-3">
                <div class="card-header">
                    <h4>Trip summary</h4>
                </div>
                <div class="info-grid">
                    <div class="info-box"><small>Distance</small><strong><?php echo $order['distance']; ?></strong></div>
                    <div class="info-box"><small>ETA</small><strong><?php echo $order['eta']; ?></strong></div>
                    <div class="info-box"><small>Delivery fee</small><strong>₹45</strong></div>
                    <div class="info-box"><small>Total</small><strong>₹<?php echo $order['amount']; ?></strong></div>
                </div>
                <div class="action-row mt-3">
                    <a href="active-delivery.php" class="btn-accept">Start delivery</a>
                    <button class="btn-secondary" type="button">Call customer</button>
                </div>
            </div>

            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h4>Route map</h4>
                </div>
                <div class="map-placeholder">
                    <div class="route-line"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
