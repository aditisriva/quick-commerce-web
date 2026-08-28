<?php
$pageTitle = 'Dashboard';
include __DIR__ . '/includes/header.php';

// All data functions are available from data.php (included via header.php)
$stats      = getDashboardStats();
$recentOrders = getDeliveryOrders();
$recentOrders = array_slice($recentOrders, 0, 5);

$todayTotal     = (int)($stats['today_total'] ?? 0);
$todayCompleted = (int)($stats['today_completed'] ?? 0);
$pending        = (int)($stats['pending'] ?? 0);
$todayCancelled = (int)($stats['today_cancelled'] ?? 0);
$todayEarnings  = $stats['today_earnings'] ?? 0;

$activeOrder = getActiveOrder();

$hour = (int)date('G');
if ($hour < 12) $greeting = 'Good morning';
elseif ($hour < 17) $greeting = 'Good afternoon';
else $greeting = 'Good evening';
?>

<div class="delivery-section">
    <div class="greeting-block">
        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <div>
                <p class="text-success fw-bold mb-1"><?php echo $greeting; ?></p>
                <h1><?php echo htmlspecialchars($deliveryBoy['name'] ?? 'Partner'); ?>, your route is ready.</h1>
            </div>
            <?php if ($availability === 'online'): ?>
                <span class="online-pill"><span class="status-dot"></span> Online</span>
            <?php elseif ($availability === 'busy'): ?>
                <span class="online-pill" style="background:rgba(255,165,0,0.15);color:#e07b00;"><span class="status-dot" style="background:#e07b00;"></span> Busy</span>
            <?php else: ?>
                <span class="online-pill" style="background:rgba(100,100,100,0.12);color:#888;"><span class="status-dot" style="background:#999;"></span> Offline</span>
            <?php endif; ?>
        </div>
        <div class="greeting-meta mt-3">
            <span>Today: <?php echo $todayTotal; ?> assigned orders</span>
            <span>Earnings: <?php echo formatCurrency($todayEarnings); ?></span>
        </div>
    </div>
</div>

<div class="delivery-section">
    <div class="row g-3">
        <div class="col-md-3 col-sm-6">
            <div class="card-delivery summary-card primary">
                <div class="summary-label">Today's Deliveries</div>
                <p class="summary-value text-dark"><?php echo $todayTotal; ?></p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card-delivery summary-card success">
                <div class="summary-label">Completed</div>
                <p class="summary-value text-dark"><?php echo $todayCompleted; ?></p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card-delivery summary-card warning">
                <div class="summary-label">Pending</div>
                <p class="summary-value text-dark"><?php echo $pending; ?></p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card-delivery summary-card danger">
                <div class="summary-label">Cancelled Today</div>
                <p class="summary-value text-dark"><?php echo $todayCancelled; ?></p>
            </div>
        </div>
    </div>
</div>

<?php if ($activeOrder): ?>
<div class="delivery-section">
    <div class="card-delivery p-3 p-md-4" style="border-left: 4px solid var(--delivery-primary);">
        <div class="card-header">
            <h3>Active Delivery</h3>
            <span class="status-badge <?php echo statusBadgeClass($activeOrder['order_status']); ?>">
                <?php echo statusLabel($activeOrder['order_status']); ?>
            </span>
        </div>
        <div class="row g-3 mt-1">
            <div class="col-md-8">
                <div class="fw-bold"><?php echo htmlspecialchars($activeOrder['order_number']); ?></div>
                <div class="text-muted"><?php echo htmlspecialchars($activeOrder['customer_name']); ?> &bull; <?php echo htmlspecialchars($activeOrder['customer_phone']); ?></div>
                <div class="text-muted mt-1"><?php echo htmlspecialchars(buildAddress($activeOrder)); ?></div>
            </div>
            <div class="col-md-4 d-flex align-items-center gap-2 justify-content-md-end">
                <a href="active-delivery.php" class="btn-accept">View Active</a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="delivery-section">
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h3>Today's orders</h3>
                    <a href="orders.php" class="btn-delivery-outline btn btn-sm">View all</a>
                </div>
                <div class="order-list">
                    <?php if (empty($recentOrders)): ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-bag-x fs-2 d-block mb-2"></i>
                            No orders assigned yet.
                        </div>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <div class="delivery-order-item">
                                <div class="order-meta">
                                    <div>
                                        <div class="order-title"><?php echo htmlspecialchars($order['order_number']); ?></div>
                                        <div class="order-subtitle"><?php echo htmlspecialchars($order['customer_name']); ?> &bull; <?php echo date('h:i A', strtotime($order['created_at'])); ?></div>
                                    </div>
                                    <span class="status-badge <?php echo statusBadgeClass($order['order_status']); ?>">
                                        <?php echo statusLabel($order['order_status']); ?>
                                    </span>
                                </div>
                                <div class="order-details">
                                    <div class="order-row"><span>Delivery address</span><strong><?php echo htmlspecialchars(buildAddress($order)); ?></strong></div>
                                    <div class="order-row"><span>Items</span><strong><?php echo (int)$order['item_count']; ?></strong></div>
                                    <div class="order-row"><span>Amount</span><strong><?php echo formatCurrency($order['total']); ?></strong></div>
                                </div>
                                <div class="action-row">
                                    <a href="order-details.php?id=<?php echo (int)$order['id']; ?>" class="btn-accept">View details</a>
                                    <?php if (in_array($order['order_status'], ['picked_up','out_for_delivery'])): ?>
                                        <a href="active-delivery.php" class="btn-secondary">Active route</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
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
                <div class="mt-3 p-3" style="background:rgba(31,170,91,0.08);border-radius:12px;">
                    <div class="fw-semibold mb-1">Today's Earnings</div>
                    <div class="fs-4 fw-bold text-success"><?php echo formatCurrency($todayEarnings); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
