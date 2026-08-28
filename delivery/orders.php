<?php
$pageTitle = 'Orders';
include __DIR__ . '/includes/header.php';

// Supported tab filters mapped to DB status values
$tabMap = [
    'all'      => null,
    'new'      => 'ready_for_pickup',
    'accepted' => 'picked_up',
    'active'   => 'out_for_delivery',
    'delivered'=> 'delivered',
    'cancelled'=> 'cancelled',
];

$activeTab = isset($_GET['tab']) && array_key_exists($_GET['tab'], $tabMap) ? $_GET['tab'] : 'all';
$statusFilter = $tabMap[$activeTab];

$orders = getDeliveryOrders($statusFilter);
?>

<div class="delivery-section">
    <div class="card-delivery p-3 p-md-4">
        <div class="card-header">
            <h3>Order queue</h3>
            <span class="badge bg-secondary"><?php echo count($orders); ?> orders</span>
        </div>

        <div class="tabs">
            <?php foreach ($tabMap as $tabKey => $tabStatus): ?>
                <a href="?tab=<?php echo $tabKey; ?>"
                   class="tab-btn <?php echo ($activeTab === $tabKey) ? 'active' : ''; ?>">
                    <?php echo ucfirst($tabKey === 'new' ? 'New/Assigned' : $tabKey); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="order-list mt-3">
            <?php if (empty($orders)): ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-bag-x fs-2 d-block mb-2"></i>
                    No orders found<?php echo $activeTab !== 'all' ? ' for this filter' : ''; ?>.
                </div>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <div class="delivery-order-item">
                        <div class="order-meta">
                            <div>
                                <div class="order-title"><?php echo htmlspecialchars($order['order_number']); ?></div>
                                <div class="order-subtitle">
                                    <?php echo htmlspecialchars($order['customer_name']); ?> &bull;
                                    <?php echo date('d M Y h:i A', strtotime($order['created_at'])); ?>
                                </div>
                            </div>
                            <span class="status-badge <?php echo statusBadgeClass($order['order_status']); ?>">
                                <?php echo statusLabel($order['order_status']); ?>
                            </span>
                        </div>

                        <div class="info-grid">
                            <div class="info-box">
                                <small>Payment</small>
                                <strong><?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?></strong>
                            </div>
                            <div class="info-box">
                                <small>Amount</small>
                                <strong><?php echo formatCurrency($order['total']); ?></strong>
                            </div>
                            <div class="info-box">
                                <small>Items</small>
                                <strong><?php echo (int)$order['item_count']; ?></strong>
                            </div>
                            <div class="info-box">
                                <small>Payment Status</small>
                                <strong><?php echo htmlspecialchars(ucfirst($order['payment_status'] ?? 'pending')); ?></strong>
                            </div>
                        </div>

                        <div class="order-row mt-3">
                            <span>Address</span>
                            <strong><?php echo htmlspecialchars(buildAddress($order)); ?></strong>
                        </div>

                        <div class="action-row">
                            <a href="order-details.php?id=<?php echo (int)$order['id']; ?>" class="btn-accept">View order</a>
                            <?php if ($order['order_status'] === 'ready_for_pickup'): ?>
                                <a href="pickup.php?id=<?php echo (int)$order['id']; ?>" class="btn-secondary">Go to Pickup</a>
                            <?php elseif (in_array($order['order_status'], ['picked_up','out_for_delivery'])): ?>
                                <a href="active-delivery.php" class="btn-secondary">Active Route</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
