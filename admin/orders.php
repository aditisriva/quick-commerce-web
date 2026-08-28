<?php
$pageTitle = 'Manage Orders';
include '../config/database.php';
include 'includes/admin-header.php';

$msg = '';

// Handle Admin Order Assignment / Status Update POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action  = $_POST['action'] ?? '';
    $orderId = (int)($_POST['order_id'] ?? 0);

    if ($action === 'assign_rider' && $orderId > 0) {
        $deliveryBoyId = (int)($_POST['delivery_boy_id'] ?? 0);
        if ($deliveryBoyId > 0) {
            $stmt = $pdo->prepare('UPDATE orders SET delivery_boy_id = ?, order_status = IF(order_status IN (\'pending\',\'confirmed\'), \'ready_for_pickup\', order_status), updated_at = NOW() WHERE id = ?');
            $stmt->execute([$deliveryBoyId, $orderId]);

            // Insert notification for delivery boy
            $getOrd = $pdo->prepare('SELECT order_number FROM orders WHERE id = ?');
            $getOrd->execute([$orderId]);
            $ordNum = $getOrd->fetchColumn();

            $notif = $pdo->prepare('INSERT INTO notifications (delivery_boy_id, title, message, type) VALUES (?, ?, ?, ?)');
            $notif->execute([$deliveryBoyId, 'New order assigned', 'Order ' . $ordNum . ' is assigned to you and ready for pickup.', 'assignment']);

            $msg = 'Delivery boy assigned successfully!';
        }
    } elseif ($action === 'update_status' && $orderId > 0) {
        $newStatus = trim($_POST['status'] ?? '');
        $allowed = ['pending','confirmed','preparing','ready_for_pickup','picked_up','out_for_delivery','delivered','cancelled'];
        if (in_array($newStatus, $allowed)) {
            $stmt = $pdo->prepare('UPDATE orders SET order_status = ?, updated_at = NOW() WHERE id = ?');
            $stmt->execute([$newStatus, $orderId]);

            // Add history
            $hist = $pdo->prepare('INSERT INTO order_status_history (order_id, status, comment) VALUES (?, ?, ?)');
            $hist->execute([$orderId, $newStatus, 'Status updated by Admin']);

            $msg = 'Order status updated to ' . $newStatus;
        }
    }
}

// Fetch orders with user and delivery boy names
$stmt = $pdo->query(
    'SELECT o.*, u.name AS customer_name, db.name AS delivery_boy_name,
            (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
     FROM orders o
     LEFT JOIN users u ON o.user_id = u.id
     LEFT JOIN delivery_boys db ON o.delivery_boy_id = db.id
     ORDER BY o.created_at DESC'
);
$orders = $stmt->fetchAll();

// Fetch active delivery boys for assignment modal
$stmtDb = $pdo->query("SELECT id, name, employee_id, availability FROM delivery_boys WHERE status = 'active'");
$deliveryBoys = $stmtDb->fetchAll();

// Stats calculation
$totalOrders     = count($orders);
$pendingCount   = 0;
$preparingCount = 0;
$deliveredCount = 0;

foreach ($orders as $o) {
    if ($o['order_status'] === 'pending') $pendingCount++;
    if ($o['order_status'] === 'preparing') $preparingCount++;
    if ($o['order_status'] === 'delivered') $deliveredCount++;
}
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Manage Orders</h1>
        <p class="page-subtitle">Track, assign, and fulfill all customer orders.</p>
    </div>
    <button class="btn btn-admin-primary">Export CSV</button>
</div>

<?php if ($msg): ?>
    <div class="alert alert-success alert-dismissible fade show mb-3">
        <?php echo htmlspecialchars($msg); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-label">All Orders</div><h3 class="stat-value"><?php echo $totalOrders; ?></h3></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-label">Pending</div><h3 class="stat-value"><?php echo $pendingCount; ?></h3></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-label">Preparing</div><h3 class="stat-value"><?php echo $preparingCount; ?></h3></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-label">Delivered</div><h3 class="stat-value"><?php echo $deliveredCount; ?></h3></div></div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Order ID</th><th>Customer</th><th>Date</th><th>Items</th><th>Amount</th><th>Payment</th><th>Delivery Boy</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No orders found in database.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                            <td><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></td>
                            <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                            <td><?php echo (int)$order['item_count']; ?></td>
                            <td>₹<?php echo number_format($order['total'], 2); ?></td>
                            <td><?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?></td>
                            <td>
                                <?php if ($order['delivery_boy_name']): ?>
                                    <span class="badge bg-light text-dark"><?php echo htmlspecialchars($order['delivery_boy_name']); ?></span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Unassigned</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $order['order_status']))); ?></span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <!-- Assign rider button -->
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#assignModal<?php echo $order['id']; ?>" title="Assign Delivery Boy">
                                        <i class="bi bi-person-plus"></i>
                                    </button>

                                    <!-- Status update modal button -->
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $order['id']; ?>" title="Update Status">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </div>

                                <!-- Assign Rider Modal -->
                                <div class="modal fade" id="assignModal<?php echo $order['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="post" class="modal-content">
                                            <input type="hidden" name="action" value="assign_rider">
                                            <input type="hidden" name="order_id" value="<?php echo (int)$order['id']; ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Assign Rider to <?php echo htmlspecialchars($order['order_number']); ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <label class="form-label">Select Delivery Boy</label>
                                                <select name="delivery_boy_id" class="form-select" required>
                                                    <option value="" disabled selected>Choose rider...</option>
                                                    <?php foreach ($deliveryBoys as $db): ?>
                                                        <option value="<?php echo $db['id']; ?>" <?php echo ($order['delivery_boy_id'] == $db['id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($db['name']); ?> (<?php echo htmlspecialchars($db['employee_id']); ?>) — <?php echo ucfirst($db['availability']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-admin-primary">Assign Rider</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Status Modal -->
                                <div class="modal fade" id="statusModal<?php echo $order['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="post" class="modal-content">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="order_id" value="<?php echo (int)$order['id']; ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Update Status: <?php echo htmlspecialchars($order['order_number']); ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <label class="form-label">New Status</label>
                                                <select name="status" class="form-select">
                                                    <?php 
                                                    $statuses = ['pending', 'confirmed', 'preparing', 'ready_for_pickup', 'picked_up', 'out_for_delivery', 'delivered', 'cancelled'];
                                                    foreach ($statuses as $st): ?>
                                                        <option value="<?php echo $st; ?>" <?php echo ($order['order_status'] === $st) ? 'selected' : ''; ?>>
                                                            <?php echo ucfirst(str_replace('_', ' ', $st)); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-admin-primary">Save Status</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
