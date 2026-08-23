<?php
$pageTitle = 'Orders';
include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="card-delivery p-3 p-md-4">
        <div class="card-header">
            <h3>Order queue</h3>
            <button class="btn-delivery-outline btn btn-sm">Filter</button>
        </div>

        <div class="tabs">
            <button class="tab-btn active" type="button">All</button>
            <button class="tab-btn" type="button">New</button>
            <button class="tab-btn" type="button">Accepted</button>
            <button class="tab-btn" type="button">Picked up</button>
            <button class="tab-btn" type="button">Out for delivery</button>
        </div>

        <div class="order-list">
            <?php foreach ($deliveryOrders as $order): ?>
                <div class="delivery-order-item">
                    <div class="order-meta">
                        <div>
                            <div class="order-title"><?php echo $order['id']; ?></div>
                            <div class="order-subtitle"><?php echo $order['customer']; ?> • <?php echo $order['time']; ?></div>
                        </div>
                        <span class="status-badge <?php echo $order['badgeClass']; ?>"><?php echo $order['status']; ?></span>
                    </div>

                    <div class="info-grid">
                        <div class="info-box"><small>Payment</small><strong><?php echo $order['payment']; ?></strong></div>
                        <div class="info-box"><small>Amount</small><strong>₹<?php echo $order['amount']; ?></strong></div>
                        <div class="info-box"><small>Items</small><strong><?php echo $order['items']; ?></strong></div>
                        <div class="info-box"><small>ETA</small><strong><?php echo $order['eta']; ?></strong></div>
                    </div>

                    <div class="order-row mt-3"><span>Address</span><strong><?php echo $order['address']; ?></strong></div>

                    <div class="action-row">
                        <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn-accept">View order</a>
                        <button class="btn-secondary" type="button">Message customer</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
