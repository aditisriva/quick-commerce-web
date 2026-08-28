<?php
$pageTitle = 'History';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
startSession();
requireDeliveryBoyLogin();
include __DIR__ . '/includes/data.php';

$validFilters = ['all', 'today', 'yesterday', 'week', 'month'];
$dateFilter   = isset($_GET['filter']) && in_array($_GET['filter'], $validFilters)
    ? $_GET['filter'] : 'all';

$history = getDeliveryHistory($dateFilter);

include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="card-delivery p-3 p-md-4">
        <div class="card-header">
            <h3>Delivery history</h3>
            <span class="badge bg-secondary"><?php echo count($history); ?> records</span>
        </div>

        <!-- Date filter tabs -->
        <div class="tabs mb-3">
            <?php
            $filterLabels = ['all' => 'All', 'today' => 'Today', 'yesterday' => 'Yesterday',
                             'week' => 'This Week', 'month' => 'This Month'];
            foreach ($filterLabels as $fkey => $flabel): ?>
                <a href="?filter=<?php echo $fkey; ?>"
                   class="tab-btn <?php echo $dateFilter === $fkey ? 'active' : ''; ?>">
                    <?php echo $flabel; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="order-list">
            <?php if (empty($history)): ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-clock-history fs-2 d-block mb-2"></i>
                    No delivery history found for this period.
                </div>
            <?php else: ?>
                <?php foreach ($history as $item): ?>
                    <div class="delivery-order-item">
                        <div class="order-meta">
                            <div>
                                <div class="order-title"><?php echo htmlspecialchars($item['order_number']); ?></div>
                                <div class="order-subtitle">
                                    <?php echo htmlspecialchars($item['customer_name']); ?> &bull;
                                    <?php echo date('d M Y', strtotime($item['created_at'])); ?>
                                </div>
                            </div>
                            <span class="status-badge <?php echo statusBadgeClass($item['order_status']); ?>">
                                <?php echo statusLabel($item['order_status']); ?>
                            </span>
                        </div>

                        <div class="info-grid">
                            <div class="info-box">
                                <small>Time</small>
                                <strong><?php echo date('h:i A', strtotime($item['created_at'])); ?></strong>
                            </div>
                            <div class="info-box">
                                <small>Order value</small>
                                <strong><?php echo formatCurrency($item['total']); ?></strong>
                            </div>
                            <div class="info-box">
                                <small>Earnings</small>
                                <strong class="text-success"><?php echo formatCurrency($item['earnings']); ?></strong>
                            </div>
                            <div class="info-box">
                                <small>Payment</small>
                                <strong class="<?php echo $item['payment_status'] === 'paid' ? 'text-success' : 'text-warning'; ?>">
                                    <?php echo ucfirst($item['payment_status'] ?? 'pending'); ?>
                                </strong>
                            </div>
                        </div>

                        <?php if ($item['delivered_at']): ?>
                            <div class="order-row mt-2">
                                <span>Delivered at</span>
                                <strong><?php echo date('d M Y h:i A', strtotime($item['delivered_at'])); ?></strong>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
