<?php
$pageTitle = 'Order Details';
include __DIR__ . '/includes/header.php';

// Get order ID from URL — ALWAYS verify ownership via DB query
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order = $orderId ? getDeliveryOrderById($orderId) : null;

if (!$order) {
    // Not found or doesn't belong to this delivery boy
    echo '<div class="delivery-section"><div class="alert alert-danger">Order not found or you do not have permission to view it.</div></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$items       = getOrderItems($orderId);
$statusHist  = getOrderStatusHistory($orderId);
$address     = buildAddress($order);

// Allowed next status for action buttons
$nextStatusMap = [
    'ready_for_pickup' => 'picked_up',
    'picked_up'        => 'out_for_delivery',
    'out_for_delivery' => 'delivered',
];
$nextStatus = $nextStatusMap[$order['order_status']] ?? null;

// Progress step calculation (0=assigned,1=picked,2=on-way,3=delivered)
$stepMap = [
    'ready_for_pickup' => 0,
    'picked_up'        => 1,
    'out_for_delivery' => 2,
    'delivered'        => 3,
];
$currentStep = $stepMap[$order['order_status']] ?? 0;
?>

<div class="delivery-section">
    <div class="mb-3">
        <a href="orders.php" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Orders
        </a>
    </div>

    <?php if (isset($_SESSION['order_action_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo htmlspecialchars($_SESSION['order_action_success']); unset($_SESSION['order_action_success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['order_action_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo htmlspecialchars($_SESSION['order_action_error']); unset($_SESSION['order_action_error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h3>Order <?php echo htmlspecialchars($order['order_number']); ?></h3>
                    <span class="status-badge <?php echo statusBadgeClass($order['order_status']); ?>">
                        <?php echo statusLabel($order['order_status']); ?>
                    </span>
                </div>

                <!-- Customer Info -->
                <div class="customer-card mt-3">
                    <div style="width:48px;height:48px;border-radius:50%;background:rgba(31,170,91,0.15);display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:var(--delivery-primary);">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-5"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                        <div class="text-muted"><?php echo htmlspecialchars($order['customer_phone']); ?></div>
                    </div>
                    <div class="ms-auto">
                        <a href="tel:<?php echo htmlspecialchars($order['customer_phone']); ?>"
                           class="btn btn-sm btn-outline-success">
                            <i class="bi bi-telephone me-1"></i> Call
                        </a>
                    </div>
                </div>

                <!-- Progress tracker -->
                <div class="progress-track mt-4">
                    <div class="progress-steps">
                        <?php
                        $steps = ['Assigned', 'Picked', 'On the way', 'Delivered'];
                        foreach ($steps as $i => $label): ?>
                            <div class="progress-step <?php echo $i < $currentStep ? 'done' : ($i === $currentStep ? 'active' : ''); ?>">
                                <?php echo $i + 1; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="progress-labels">
                        <?php foreach ($steps as $label): ?>
                            <span><?php echo $label; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Delivery Address -->
                <div class="address-block mt-4">
                    <div class="fw-bold mb-2">Delivery address</div>
                    <div class="text-muted"><?php echo htmlspecialchars($address); ?></div>
                    <?php if (!empty($order['delivery_notes'])): ?>
                        <div class="mt-3">
                            <small class="text-muted d-block">Delivery instructions</small>
                            <strong><?php echo htmlspecialchars($order['delivery_notes']); ?></strong>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Order Items -->
                <div class="mt-4">
                    <div class="fw-bold mb-2">Order items</div>
                    <div class="product-list">
                        <?php foreach ($items as $item): ?>
                            <div class="product-item">
                                <div class="product-main">
                                    <div style="width:40px;height:40px;background:rgba(31,170,91,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                        <i class="bi bi-bag" style="color:var(--delivery-primary);"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                        <small class="text-muted">Qty: <?php echo (int)$item['quantity']; ?></small>
                                    </div>
                                </div>
                                <div class="fw-bold"><?php echo formatCurrency($item['total']); ?></div>
                            </div>
                        <?php endforeach; ?>
                        <?php if (empty($items)): ?>
                            <div class="text-muted">No items found.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Order totals -->
                <div class="mt-3 p-3" style="background:#f8f9fa;border-radius:10px;">
                    <div class="d-flex justify-content-between mb-1"><span>Subtotal</span><strong><?php echo formatCurrency($order['subtotal']); ?></strong></div>
                    <?php if ($order['discount'] > 0): ?>
                        <div class="d-flex justify-content-between mb-1 text-success"><span>Discount</span><strong>-<?php echo formatCurrency($order['discount']); ?></strong></div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between mb-1"><span>Delivery Fee</span><strong><?php echo formatCurrency($order['delivery_fee'] ?? 0); ?></strong></div>
                    <div class="d-flex justify-content-between fw-bold border-top pt-2 mt-2">
                        <span>Total</span><span><?php echo formatCurrency($order['total']); ?></span>
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="mt-3 p-3" style="background:#f8f9fa;border-radius:10px;">
                    <div class="fw-bold mb-2">Payment</div>
                    <div class="d-flex justify-content-between">
                        <span>Method</span>
                        <strong><?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span>Status</span>
                        <strong class="<?php echo $order['payment_status'] === 'paid' ? 'text-success' : 'text-warning'; ?>">
                            <?php echo ucfirst($order['payment_status'] ?? 'pending'); ?>
                        </strong>
                    </div>
                    <?php if (strtolower($order['payment_method']) === 'cod' && $order['payment_status'] !== 'paid'): ?>
                        <div class="alert alert-warning mt-2 mb-0 py-2 px-3" style="font-size:0.9rem;">
                            <i class="bi bi-cash-coin me-1"></i>
                            Collect <strong><?php echo formatCurrency($order['total']); ?></strong> cash on delivery.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Status History Timeline -->
            <?php if (!empty($statusHist)): ?>
                <div class="card-delivery p-3 p-md-4 mt-3">
                    <h4 class="mb-3">Status Timeline</h4>
                    <div class="timeline">
                        <?php foreach ($statusHist as $hist): ?>
                            <div class="timeline-item done">
                                <strong><?php echo statusLabel($hist['status']); ?></strong>
                                <div class="text-muted"><?php echo date('d M Y h:i A', strtotime($hist['created_at'])); ?></div>
                                <?php if ($hist['comment']): ?>
                                    <div class="text-muted small"><?php echo htmlspecialchars($hist['comment']); ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="card-delivery p-3 p-md-4 mb-3">
                <div class="card-header">
                    <h4>Trip summary</h4>
                </div>
                <div class="info-grid">
                    <div class="info-box">
                        <small>Order Date</small>
                        <strong><?php echo date('d M Y', strtotime($order['created_at'])); ?></strong>
                    </div>
                    <div class="info-box">
                        <small>Payment</small>
                        <strong><?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?></strong>
                    </div>
                    <div class="info-box">
                        <small>Total</small>
                        <strong><?php echo formatCurrency($order['total']); ?></strong>
                    </div>
                    <div class="info-box">
                        <small>Status</small>
                        <strong><?php echo statusLabel($order['order_status']); ?></strong>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-row mt-3">
                    <?php if ($order['order_status'] === 'ready_for_pickup'): ?>
                        <a href="pickup.php?id=<?php echo (int)$order['id']; ?>" class="btn-accept">Go to Pickup</a>
                    <?php elseif ($order['order_status'] === 'picked_up'): ?>
                        <a href="active-delivery.php" class="btn-accept">Start Delivery</a>
                    <?php elseif ($order['order_status'] === 'out_for_delivery'): ?>
                        <a href="confirmation.php?id=<?php echo (int)$order['id']; ?>" class="btn-accept">Confirm Delivery</a>
                    <?php elseif ($order['order_status'] === 'delivered'): ?>
                        <a href="success.php?id=<?php echo (int)$order['id']; ?>" class="btn-accept">View Success</a>
                    <?php endif; ?>
                    <a href="tel:<?php echo htmlspecialchars($order['customer_phone']); ?>" class="btn-secondary">Call Customer</a>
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
