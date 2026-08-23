<?php
$pageTitle = 'History';
include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="card-delivery p-3 p-md-4">
        <div class="card-header">
            <h3>Recent deliveries</h3>
            <button class="btn-delivery-outline btn btn-sm">Export</button>
        </div>

        <div class="order-list">
            <?php foreach ($deliveryHistory as $historyItem): ?>
                <div class="delivery-order-item">
                    <div class="order-meta">
                        <div>
                            <div class="order-title"><?php echo $historyItem['id']; ?></div>
                            <div class="order-subtitle"><?php echo $historyItem['customer']; ?> • <?php echo $historyItem['date']; ?></div>
                        </div>
                        <span class="status-badge status-delivered"><?php echo $historyItem['status']; ?></span>
                    </div>

                    <div class="info-grid">
                        <div class="info-box"><small>Time</small><strong><?php echo $historyItem['time']; ?></strong></div>
                        <div class="info-box"><small>Order value</small><strong><?php echo $historyItem['amount']; ?></strong></div>
                        <div class="info-box"><small>Earnings</small><strong><?php echo $historyItem['earning']; ?></strong></div>
                        <div class="info-box"><small>Status</small><strong><?php echo $historyItem['status']; ?></strong></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
