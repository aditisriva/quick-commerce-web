<?php
$pageTitle = 'Earnings';
include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="row g-3">
        <?php foreach ($earningsSummary as $card): ?>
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
                    <h3>Settlement history</h3>
                </div>
                <div class="order-list">
                    <div class="delivery-order-item">
                        <div class="order-meta">
                            <div>
                                <div class="order-title">Payout - Aug 2026</div>
                                <div class="order-subtitle">Transferred on 28 Aug 2026</div>
                            </div>
                            <span class="status-badge status-delivered">Completed</span>
                        </div>
                        <div class="info-grid">
                            <div class="info-box"><small>Gross</small><strong>₹1,520</strong></div>
                            <div class="info-box"><small>Service fee</small><strong>₹120</strong></div>
                            <div class="info-box"><small>Bonus</small><strong>₹180</strong></div>
                            <div class="info-box"><small>Net</small><strong>₹1,580</strong></div>
                        </div>
                    </div>

                    <div class="delivery-order-item">
                        <div class="order-meta">
                            <div>
                                <div class="order-title">Payout - Jul 2026</div>
                                <div class="order-subtitle">Transferred on 24 Jul 2026</div>
                            </div>
                            <span class="status-badge status-delivered">Completed</span>
                        </div>
                        <div class="info-grid">
                            <div class="info-box"><small>Gross</small><strong>₹1,410</strong></div>
                            <div class="info-box"><small>Service fee</small><strong>₹115</strong></div>
                            <div class="info-box"><small>Bonus</small><strong>₹140</strong></div>
                            <div class="info-box"><small>Net</small><strong>₹1,435</strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h4>Today’s payout</h4>
                </div>
                <div class="info-box mb-2"><small>Base pay</small><strong>₹950</strong></div>
                <div class="info-box mb-2"><small>Distance bonus</small><strong>₹210</strong></div>
                <div class="info-box mb-2"><small>Peak hour bonus</small><strong>₹120</strong></div>
                <div class="info-box"><small>Estimated payout</small><strong>₹1,280</strong></div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
