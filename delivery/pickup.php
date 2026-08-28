<?php
$pageTitle = 'Pickup';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
startSession();
requireDeliveryBoyLogin();
include __DIR__ . '/includes/data.php';

$deliveryBoyId = $_SESSION['delivery_boy_id'];
$pageTitle     = 'Pickup';

// Handle pickup confirmation POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'confirm_pickup') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['order_action_error'] = 'Security check failed. Please try again.';
        header('Location: pickup.php');
        exit;
    }

    $orderId = (int)($_POST['order_id'] ?? 0);
    if (!$orderId) {
        $_SESSION['order_action_error'] = 'Invalid order.';
        header('Location: pickup.php');
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Lock the row and verify ownership + status
        $stmt = $pdo->prepare(
            'SELECT id, order_status, user_id FROM orders
             WHERE id = ? AND delivery_boy_id = ? FOR UPDATE'
        );
        $stmt->execute([$orderId, $deliveryBoyId]);
        $order = $stmt->fetch();

        if (!$order) {
            throw new Exception('Order not found or not assigned to you.');
        }
        if ($order['order_status'] !== 'ready_for_pickup') {
            throw new Exception('Order is not in ready_for_pickup status. Current: ' . $order['order_status']);
        }

        // Update order status
        $upd = $pdo->prepare(
            "UPDATE orders SET order_status = 'picked_up', picked_up_at = NOW(), updated_at = NOW()
             WHERE id = ?"
        );
        $upd->execute([$orderId]);

        // Add status history
        addStatusHistory($orderId, 'picked_up', 'Delivery boy confirmed pickup.', $deliveryBoyId);

        // Update delivery boy availability to busy
        $avail = $pdo->prepare("UPDATE delivery_boys SET availability = 'busy' WHERE id = ?");
        $avail->execute([$deliveryBoyId]);

        // Notify customer
        notifyUser($order['user_id'],
            'Order Picked Up',
            'Your order is picked up and is on the way!',
            'order_update'
        );

        $pdo->commit();
        $_SESSION['order_action_success'] = 'Pickup confirmed! Order is now picked up.';
        header('Location: active-delivery.php');
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log('Pickup error: ' . $e->getMessage());
        $_SESSION['order_action_error'] = 'Pickup failed: ' . $e->getMessage();
        header('Location: pickup.php');
        exit;
    }
}

// Get the order to pick up — from URL param or find the active ready_for_pickup order
$orderId    = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pickupOrder = null;

if ($orderId) {
    $pickupOrder = getDeliveryOrderById($orderId);
    if ($pickupOrder && $pickupOrder['order_status'] !== 'ready_for_pickup') {
        $pickupOrder = null; // Not in correct state
    }
} else {
    // Find the first ready_for_pickup order for this delivery boy
    $rOrders = getDeliveryOrders('ready_for_pickup');
    $pickupOrder = $rOrders[0] ?? null;
}

$pickupItems = $pickupOrder ? getOrderItems($pickupOrder['id']) : [];

include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <?php if (isset($_SESSION['order_action_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo htmlspecialchars($_SESSION['order_action_error']); unset($_SESSION['order_action_error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!$pickupOrder): ?>
        <div class="card-delivery p-4 text-center">
            <i class="bi bi-bag-check fs-1 text-muted d-block mb-3"></i>
            <h4>No pickup pending</h4>
            <p class="text-muted">There are no orders waiting for pickup at this moment.</p>
            <a href="orders.php" class="btn-accept">View All Orders</a>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card-delivery p-3 p-md-4">
                    <div class="card-header">
                        <h3>Store pickup — <?php echo htmlspecialchars($pickupOrder['order_number']); ?></h3>
                        <span class="status-badge status-accepted">Ready for Pickup</span>
                    </div>

                    <div class="address-block">
                        <div class="fw-bold mb-2">Customer</div>
                        <div class="fw-semibold"><?php echo htmlspecialchars($pickupOrder['customer_name']); ?></div>
                        <div class="text-muted"><?php echo htmlspecialchars($pickupOrder['customer_phone']); ?></div>
                    </div>

                    <div class="address-block mt-3">
                        <div class="fw-bold mb-2">Delivery address</div>
                        <div class="text-muted"><?php echo htmlspecialchars(buildAddress($pickupOrder)); ?></div>
                    </div>

                    <div class="mt-4">
                        <div class="fw-bold mb-3">Items to collect (<?php echo count($pickupItems); ?> items)</div>
                        <div class="product-list">
                            <?php foreach ($pickupItems as $i => $item): ?>
                                <div class="product-item">
                                    <div class="product-main">
                                        <div class="form-check mt-1">
                                            <input class="form-check-input pickup-item-check"
                                                   type="checkbox"
                                                   id="item_<?php echo $i; ?>"
                                                   checked>
                                        </div>
                                        <div>
                                            <div class="fw-semibold"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                            <small class="text-muted">Qty: <?php echo (int)$item['quantity']; ?></small>
                                        </div>
                                    </div>
                                    <span class="fw-bold"><?php echo formatCurrency($item['total']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Payment info for COD -->
                    <?php if (strtolower($pickupOrder['payment_method']) === 'cod'): ?>
                        <div class="alert alert-warning mt-3">
                            <i class="bi bi-cash-coin me-2"></i>
                            <strong>COD Order:</strong> Collect <?php echo formatCurrency($pickupOrder['total']); ?> from customer on delivery.
                        </div>
                    <?php endif; ?>

                    <form method="post" id="pickupForm" class="mt-4">
                        <?php echo csrfTokenInput(); ?>
                        <input type="hidden" name="action" value="confirm_pickup">
                        <input type="hidden" name="order_id" value="<?php echo (int)$pickupOrder['id']; ?>">
                        <div class="action-row">
                            <button type="submit" class="btn-accept" id="confirmPickupBtn">
                                <i class="bi bi-bag-check me-1"></i>Confirm Pickup
                            </button>
                            <a href="order-details.php?id=<?php echo (int)$pickupOrder['id']; ?>" class="btn-secondary">View Details</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-delivery p-3 p-md-4">
                    <div class="card-header">
                        <h4>Order summary</h4>
                    </div>
                    <div class="info-grid">
                        <div class="info-box"><small>Order ID</small><strong><?php echo htmlspecialchars($pickupOrder['order_number']); ?></strong></div>
                        <div class="info-box"><small>Items</small><strong><?php echo count($pickupItems); ?></strong></div>
                        <div class="info-box"><small>Payment</small><strong><?php echo htmlspecialchars($pickupOrder['payment_method'] ?? 'N/A'); ?></strong></div>
                        <div class="info-box"><small>Total</small><strong><?php echo formatCurrency($pickupOrder['total']); ?></strong></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
