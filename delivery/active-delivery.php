<?php
$pageTitle = 'Active Delivery';
include __DIR__ . '/includes/header.php';
$activeOrder = $deliveryOrders[2];
?>

<div class="delivery-section">
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h3>Current trip</h3>
                    <span class="status-badge status-picked">Picked up</span>
                </div>

                <div class="map-placeholder mb-3">
                    <div class="route-line"></div>
                </div>

                <div class="customer-card">
                    <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=300&q=80" alt="Customer avatar">
                    <div>
                        <div class="fw-bold fs-5"><?php echo $activeOrder['customer']; ?></div>
                        <div class="text-muted"><?php echo $activeOrder['phone']; ?></div>
                    </div>
                </div>

                <div class="address-block mt-3">
                    <div class="fw-bold mb-2">Destination</div>
                    <div class="text-muted"><?php echo $activeOrder['address']; ?></div>
                </div>

                <div class="action-row mt-4">
                    <a href="confirmation.php" class="btn-accept">Confirm arrival</a>
                    <a href="pickup.php" class="btn-secondary">Pickup</a>
                    <button class="btn-secondary" type="button">Call customer</button>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h4>Trip details</h4>
                </div>
                <div class="info-grid">
                    <div class="info-box"><small>Order ID</small><strong><?php echo $activeOrder['id']; ?></strong></div>
                    <div class="info-box"><small>ETA</small><strong><?php echo $activeOrder['eta']; ?></strong></div>
                    <div class="info-box"><small>Distance</small><strong><?php echo $activeOrder['distance']; ?></strong></div>
                    <div class="info-box"><small>Payment</small><strong><?php echo $activeOrder['payment']; ?></strong></div>
                </div>

                <div class="timeline mt-3">
                    <div class="timeline-item done"><strong>Order accepted</strong><div class="text-muted">09:30 AM</div></div>
                    <div class="timeline-item done"><strong>Store pickup</strong><div class="text-muted">09:52 AM</div></div>
                    <div class="timeline-item current"><strong>Customer delivery</strong><div class="text-muted">In progress</div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
