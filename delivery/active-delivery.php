<?php
$pageTitle = 'Active Delivery';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
startSession();
requireDeliveryBoyLogin();
include __DIR__ . '/includes/data.php';

$deliveryBoyId = $_SESSION['delivery_boy_id'];

// Handle "Start Delivery" POST — transitions picked_up → out_for_delivery
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'start_delivery') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['order_action_error'] = 'Security check failed.';
        header('Location: active-delivery.php');
        exit;
    }

    $orderId = (int)($_POST['order_id'] ?? 0);
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'SELECT id, order_status, user_id FROM orders
             WHERE id = ? AND delivery_boy_id = ? FOR UPDATE'
        );
        $stmt->execute([$orderId, $deliveryBoyId]);
        $order = $stmt->fetch();

        if (!$order) throw new Exception('Order not found or not assigned to you.');
        if ($order['order_status'] !== 'picked_up') {
            throw new Exception('Order must be in picked_up status to start delivery. Current: ' . $order['order_status']);
        }

        $upd = $pdo->prepare(
            "UPDATE orders SET order_status = 'out_for_delivery', updated_at = NOW()
             WHERE id = ?"
        );
        $upd->execute([$orderId]);

        addStatusHistory($orderId, 'out_for_delivery', 'Delivery boy started delivery.', $deliveryBoyId);

        notifyUser($order['user_id'],
            'Out for Delivery',
            'Your order is out for delivery and will arrive soon!',
            'order_update'
        );

        $pdo->commit();
        $_SESSION['order_action_success'] = 'Delivery started! Heading to customer.';
        header('Location: active-delivery.php');
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log('Start delivery error: ' . $e->getMessage());
        $_SESSION['order_action_error'] = 'Error: ' . $e->getMessage();
        header('Location: active-delivery.php');
        exit;
    }
}

// Load the active order (picked_up or out_for_delivery)
$activeOrder = getActiveOrder();
$statusHist  = $activeOrder ? getOrderStatusHistory($activeOrder['id']) : [];

include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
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

    <?php if (!$activeOrder): ?>
        <div class="card-delivery p-4 text-center">
            <i class="bi bi-geo-alt fs-1 text-muted d-block mb-3"></i>
            <h4>No active delivery</h4>
            <p class="text-muted">You don't have an active delivery right now.</p>
            <a href="orders.php" class="btn-accept">View Orders</a>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card-delivery p-3 p-md-4">
                    <div class="card-header">
                        <h3>Current trip — <?php echo htmlspecialchars($activeOrder['order_number']); ?></h3>
                        <span class="status-badge <?php echo statusBadgeClass($activeOrder['order_status']); ?>">
                            <?php echo statusLabel($activeOrder['order_status']); ?>
                        </span>
                    </div>

                    <div class="map-placeholder mb-3">
                        <div class="route-line"></div>
                    </div>

                    <div class="customer-card">
                        <div style="width:48px;height:48px;border-radius:50%;background:rgba(31,170,91,0.15);display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:var(--delivery-primary);">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5"><?php echo htmlspecialchars($activeOrder['customer_name']); ?></div>
                            <div class="text-muted"><?php echo htmlspecialchars($activeOrder['customer_phone']); ?></div>
                        </div>
                    </div>

                    <div class="address-block mt-3">
                        <div class="fw-bold mb-2">Destination</div>
                        <div class="text-muted"><?php echo htmlspecialchars(buildAddress($activeOrder)); ?></div>
                    </div>

                    <!-- COD reminder -->
                    <?php if (strtolower($activeOrder['payment_method']) === 'cod'): ?>
                        <div class="alert alert-warning mt-3">
                            <i class="bi bi-cash-coin me-2"></i>
                            <strong>COD:</strong> Collect <?php echo formatCurrency($activeOrder['total']); ?> from customer.
                        </div>
                    <?php endif; ?>

                    <div class="action-row mt-4">
                        <?php if ($activeOrder['order_status'] === 'picked_up'): ?>
                            <form method="post" class="d-inline">
                                <?php echo csrfTokenInput(); ?>
                                <input type="hidden" name="action" value="start_delivery">
                                <input type="hidden" name="order_id" value="<?php echo (int)$activeOrder['id']; ?>">
                                <button type="submit" class="btn-accept">
                                    <i class="bi bi-bicycle me-1"></i> Start Delivery
                                </button>
                            </form>
                        <?php elseif ($activeOrder['order_status'] === 'out_for_delivery'): ?>
                            <a href="confirmation.php?id=<?php echo (int)$activeOrder['id']; ?>" class="btn-accept">
                                <i class="bi bi-check-circle me-1"></i> Confirm Arrival
                            </a>
                        <?php endif; ?>

                        <a href="tel:<?php echo htmlspecialchars($activeOrder['customer_phone']); ?>" class="btn-secondary">
                            <i class="bi bi-telephone me-1"></i> Call Customer
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-delivery p-3 p-md-4">
                    <div class="card-header">
                        <h4>Trip details</h4>
                    </div>
                    <div class="info-grid">
                        <div class="info-box"><small>Order ID</small><strong><?php echo htmlspecialchars($activeOrder['order_number']); ?></strong></div>
                        <div class="info-box"><small>Total</small><strong><?php echo formatCurrency($activeOrder['total']); ?></strong></div>
                        <div class="info-box"><small>Payment</small><strong><?php echo htmlspecialchars($activeOrder['payment_method'] ?? 'N/A'); ?></strong></div>
                        <div class="info-box"><small>Status</small><strong><?php echo statusLabel($activeOrder['order_status']); ?></strong></div>
                    </div>

                    <?php if (!empty($statusHist)): ?>
                        <div class="timeline mt-3">
                            <?php foreach ($statusHist as $hist): ?>
                                <div class="timeline-item done">
                                    <strong><?php echo statusLabel($hist['status']); ?></strong>
                                    <div class="text-muted"><?php echo date('h:i A', strtotime($hist['created_at'])); ?></div>
                                </div>
                            <?php endforeach; ?>
                            <?php if ($activeOrder['order_status'] !== 'delivered'): ?>
                                <div class="timeline-item current">
                                    <strong>Customer delivery</strong>
                                    <div class="text-muted">In progress</div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
