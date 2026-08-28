<?php
$pageTitle = 'Earnings';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
startSession();
requireDeliveryBoyLogin();
include __DIR__ . '/includes/data.php';

$summary  = getEarningsSummary();
$earnings = getEarningsList(20);

$summaryCards = [
    ['label' => "Today's Earnings", 'value' => formatCurrency($summary['today']), 'class' => 'primary'],
    ['label' => 'This Week',        'value' => formatCurrency($summary['week']),  'class' => 'success'],
    ['label' => 'This Month',       'value' => formatCurrency($summary['month']), 'class' => 'warning'],
    ['label' => 'Total Earnings',   'value' => formatCurrency($summary['total']), 'class' => 'info'],
];

include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="row g-3">
        <?php foreach ($summaryCards as $card): ?>
            <div class="col-md-3 col-sm-6">
                <div class="card-delivery summary-card <?php echo $card['class']; ?>">
                    <div class="summary-label"><?php echo $card['label']; ?></div>
                    <p class="summary-value"><?php echo $card['value']; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="delivery-section">
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h3>Earnings per delivery</h3>
                </div>
                <div class="order-list">
                    <?php if (empty($earnings)): ?>
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-wallet2 fs-2 d-block mb-2"></i>
                            No earnings recorded yet. Complete deliveries to see your earnings here.
                        </div>
                    <?php else: ?>
                        <?php foreach ($earnings as $e): ?>
                            <div class="delivery-order-item">
                                <div class="order-meta">
                                    <div>
                                        <div class="order-title"><?php echo htmlspecialchars($e['order_number']); ?></div>
                                        <div class="order-subtitle">
                                            <?php echo htmlspecialchars($e['customer_name']); ?> &bull;
                                            <?php echo date('d M Y', strtotime($e['created_at'])); ?>
                                        </div>
                                    </div>
                                    <span class="status-badge status-delivered">Completed</span>
                                </div>
                                <div class="info-grid">
                                    <div class="info-box"><small>Base</small><strong><?php echo formatCurrency($e['base_earning']); ?></strong></div>
                                    <div class="info-box"><small>Bonus</small><strong><?php echo formatCurrency($e['bonus']); ?></strong></div>
                                    <div class="info-box"><small>Total Earned</small><strong class="text-success"><?php echo formatCurrency($e['total_earning']); ?></strong></div>
                                    <div class="info-box"><small>Date</small><strong><?php echo date('d M', strtotime($e['created_at'])); ?></strong></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h4>Today's breakdown</h4>
                </div>
                <div class="info-box mb-2"><small>Base pay (deliveries)</small><strong><?php echo formatCurrency($summary['today']); ?></strong></div>
                <div class="info-box mb-2"><small>Bonus</small><strong>₹0.00</strong></div>
                <div class="info-box"><small>Total Today</small><strong class="text-success fs-5"><?php echo formatCurrency($summary['today']); ?></strong></div>

                <hr class="my-3">
                <div class="info-box mb-2"><small>This Week</small><strong><?php echo formatCurrency($summary['week']); ?></strong></div>
                <div class="info-box mb-2"><small>This Month</small><strong><?php echo formatCurrency($summary['month']); ?></strong></div>
                <div class="info-box"><small>All Time Total</small><strong><?php echo formatCurrency($summary['total']); ?></strong></div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
