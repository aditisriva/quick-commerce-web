<?php
$pageTitle = 'Delivery Success';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
startSession();
requireDeliveryBoyLogin();
include __DIR__ . '/includes/data.php';

$deliveryBoyId = $_SESSION['delivery_boy_id'];

// Get the completed order — from URL or from session
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_SESSION['last_completed_order_id'] ?? 0);

// Verify it belongs to this delivery boy AND is delivered
$order    = null;
$earnings = null;
$items    = [];

if ($orderId) {
    $stmt = $pdo->prepare(
        'SELECT o.*, u.name AS customer_name, u.phone AS customer_phone,
                a.house, a.street, a.area, a.city, a.state, a.pincode
         FROM orders o
         JOIN users u ON o.user_id = u.id
         LEFT JOIN addresses a ON o.address_id = a.id
         WHERE o.id = ? AND o.delivery_boy_id = ? AND o.order_status = \'delivered\'
         LIMIT 1'
    );
    $stmt->execute([$orderId, $deliveryBoyId]);
    $order = $stmt->fetch() ?: null;

    if ($order) {
        $items = getOrderItems($orderId);
        // Get earnings record for this order
        $estmt = $pdo->prepare(
            'SELECT * FROM delivery_earnings WHERE order_id = ? AND delivery_boy_id = ? LIMIT 1'
        );
        $estmt->execute([$orderId, $deliveryBoyId]);
        $earnings = $estmt->fetch() ?: null;
    }
}

// Clear the last_completed_order_id from session to prevent re-use
// (but keep orderId for this page load)
unset($_SESSION['last_completed_order_id']);

include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <?php if (!$order): ?>
        <div class="card-delivery p-4 text-center">
            <i class="bi bi-exclamation-circle fs-1 text-warning d-block mb-3"></i>
            <h4>No completed delivery found</h4>
            <p class="text-muted">The delivery record could not be found or does not belong to you.</p>
            <a href="dashboard.php" class="btn-accept">Back to Dashboard</a>
        </div>
    <?php else: ?>
        <div class="card-delivery p-4 text-center">
            <div class="mx-auto" style="width:90px;height:90px;border-radius:50%;background:rgba(31,170,91,0.14);display:grid;place-items:center;color:var(--delivery-primary-dark);font-size:2.5rem;">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <h2 class="mt-3 fw-bold">Delivery Completed!</h2>
            <p class="text-muted mb-4">
                Order <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                has been successfully delivered
                <?php if ($order['delivered_at']): ?>
                    on <?php echo date('d M Y \a\t h:i A', strtotime($order['delivered_at'])); ?>
                <?php endif; ?>.
            </p>

            <div class="row g-3 text-start mb-4">
                <div class="col-md-3 col-6">
                    <div class="info-box">
                        <small>Order Amount</small>
                        <strong><?php echo formatCurrency($order['total']); ?></strong>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="info-box">
                        <small>Payment</small>
                        <strong><?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?></strong>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="info-box">
                        <small>Payment Status</small>
                        <strong class="<?php echo $order['payment_status'] === 'paid' ? 'text-success' : 'text-warning'; ?>">
                            <?php echo ucfirst($order['payment_status'] ?? 'pending'); ?>
                        </strong>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="info-box">
                        <small>Your Earnings</small>
                        <strong class="text-success">
                            <?php echo $earnings ? formatCurrency($earnings['total_earning']) : '₹40.00'; ?>
                        </strong>
                    </div>
                </div>
            </div>

            <div class="row g-3 text-start mb-4">
                <div class="col-12">
                    <div class="p-3" style="background:#f8f9fa;border-radius:12px;">
                        <div class="fw-semibold mb-2">Delivered to</div>
                        <div><strong><?php echo htmlspecialchars($order['customer_name']); ?></strong></div>
                        <div class="text-muted"><?php echo htmlspecialchars(buildAddress($order)); ?></div>
                    </div>
                </div>
            </div>

            <div class="action-row justify-content-center">
                <a href="dashboard.php" class="btn-accept">Back to Dashboard</a>
                <a href="history.php" class="btn-secondary">View History</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
