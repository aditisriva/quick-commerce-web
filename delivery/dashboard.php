<?php
$pageTitle = 'Dashboard';
include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="greeting-block">
        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <div>
                <p class="text-success fw-bold mb-1">Good morning</p>
                <h1>Rahul, your route is ready.</h1>
            </div>
            <span class="online-pill"><span class="status-dot"></span> Online</span>
        </div>
        <div class="greeting-meta mt-3">
            <span>Today: 18 assigned orders • 6.4 km average distance</span>
            <span>Next check-in: 11:00 AM</span>
        </div>
    </div>
</div>

<div class="delivery-section">
    <div class="row g-3">
        <?php foreach ($deliveryDashboardCards as $card): ?>
            <div class="col-md-3 col-sm-6">
                <div class="card-delivery summary-card <?php echo $card['class']; ?>">
                    <div class="summary-label"><?php echo $card['label']; ?></div>
                    <p class="summary-value text-dark"><?php echo $card['value']; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="delivery-section">
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h3>Today’s orders</h3>
                    <a href="orders.php" class="btn-delivery-outline btn btn-sm">View all</a>
                </div>
                <div class="order-list">
                    <?php foreach (array_slice($deliveryOrders, 0, 3) as $order): ?>
                        <div class="delivery-order-item">
                            <div class="order-meta">
                                <div>
                                    <div class="order-title"><?php echo $order['id']; ?></div>
                                    <div class="order-subtitle"><?php echo $order['customer']; ?> • <?php echo $order['time']; ?></div>
                                </div>
                                <span class="status-badge <?php echo $order['badgeClass']; ?>"><?php echo $order['status']; ?></span>
                            </div>
                            <div class="order-details">
                                <div class="order-row"><span>Delivery address</span><strong><?php echo $order['address']; ?></strong></div>
                                <div class="order-row"><span>Items</span><strong><?php echo $order['items']; ?></strong></div>
                                <div class="order-row"><span>Distance</span><strong><?php echo $order['distance']; ?></strong></div>
                            </div>
                            <div class="action-row">
                                <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn-accept">View details</a>
                                <a href="active-delivery.php" class="btn-secondary">Start route</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h3>Quick actions</h3>
                </div>
                <div class="quick-actions">
                    <a href="active-delivery.php" class="quick-action"><i class="bi bi-geo-alt"></i> Active route</a>
                    <a href="pickup.php" class="quick-action"><i class="bi bi-bag-check"></i> Pickup</a>
                    <a href="history.php" class="quick-action"><i class="bi bi-clock-history"></i> History</a>
                    <a href="earnings.php" class="quick-action"><i class="bi bi-wallet2"></i> Earnings</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
