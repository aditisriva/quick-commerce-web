<?php
$pageTitle = 'Order Details';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$orderId) {
    echo '<div class="alert alert-danger m-3">Invalid order ID.</div>';
    include 'includes/admin-footer.php';
    exit;
}

// ----------------------------------------------------
// HANDLERS FOR STATUS UPDATE & RIDER ASSIGNMENT
// ----------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'assign_rider') {
            $deliveryBoyId = (int)($_POST['delivery_boy_id'] ?? 0);
            if ($deliveryBoyId > 0) {
                try {
                    $pdo->beginTransaction();

                    // Check if order exists and is not cancelled/delivered
                    $stmt = $pdo->prepare("SELECT order_number, order_status, user_id FROM orders WHERE id = ? FOR UPDATE");
                    $stmt->execute([$orderId]);
                    $orderData = $stmt->fetch();

                    if ($orderData) {
                        if (in_array($orderData['order_status'], ['delivered', 'cancelled'])) {
                            throw new Exception('Cannot assign rider to a completed or cancelled order.');
                        }

                        // Update order
                        $upd = $pdo->prepare("UPDATE orders SET delivery_boy_id = ?, order_status = IF(order_status IN ('pending','confirmed'), 'ready_for_pickup', order_status), updated_at = NOW() WHERE id = ?");
                        $upd->execute([$deliveryBoyId, $orderId]);

                        // Add history
                        $hist = $pdo->prepare("INSERT INTO order_status_history (order_id, status, comment) VALUES (?, 'ready_for_pickup', 'Rider assigned by admin')");
                        $hist->execute([$orderId]);

                        // Notify rider
                        $notif = $pdo->prepare("INSERT INTO notifications (delivery_boy_id, title, message, type) VALUES (?, 'New order assigned', ?, 'assignment')");
                        $notif->execute([$deliveryBoyId, 'Order ' . $orderData['order_number'] . ' has been assigned to you.']);

                        $pdo->commit();
                        $successMsg = 'Rider assigned successfully!';
                    } else {
                        throw new Exception('Order not found.');
                    }
                } catch (Exception $e) {
                    $pdo->rollBack();
                    $errorMsg = $e->getMessage();
                }
            }
        } elseif ($action === 'update_status') {
            $newStatus = sanitizeInput($_POST['status'] ?? '');
            $comment = sanitizeInput($_POST['comment'] ?? 'Status updated by administrator');

            $allowed = ['pending', 'confirmed', 'preparing', 'ready_for_pickup', 'picked_up', 'out_for_delivery', 'delivered', 'cancelled'];
            if (in_array($newStatus, $allowed)) {
                try {
                    $pdo->beginTransaction();

                    // Get order details
                    $stmt = $pdo->prepare("SELECT order_status, user_id, order_number, delivery_boy_id FROM orders WHERE id = ? FOR UPDATE");
                    $stmt->execute([$orderId]);
                    $orderData = $stmt->fetch();

                    if ($orderData) {
                        // Update status
                        $upd = $pdo->prepare("UPDATE orders SET order_status = ?, updated_at = NOW() WHERE id = ?");
                        $upd->execute([$newStatus, $orderId]);

                        // Log history
                        $hist = $pdo->prepare("INSERT INTO order_status_history (order_id, status, comment) VALUES (?, ?, ?)");
                        $hist->execute([$orderId, $newStatus, $comment]);

                        // Notify customer
                        $custNotif = $pdo->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, 'order_update')");
                        $custNotif->execute([
                            $orderData['user_id'],
                            'Order Status: ' . ucfirst(str_replace('_', ' ', $newStatus)),
                            'Your order ' . $orderData['order_number'] . ' status has been updated to ' . str_replace('_', ' ', $newStatus) . '.'
                        ]);

                        // If status is cancelled, restore stock
                        if ($newStatus === 'cancelled') {
                            // Get items
                            $stmtItems = $pdo->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
                            $stmtItems->execute([$orderId]);
                            $items = $stmtItems->fetchAll();

                            foreach ($items as $item) {
                                $pdo->prepare("UPDATE products SET stock = stock + ? WHERE id = ?")->execute([$item['quantity'], $item['product_id']]);
                                // Log inventory history
                                $pdo->prepare("
                                    INSERT INTO inventory_history (product_id, previous_stock, quantity_added, quantity_removed, new_stock, reason)
                                    SELECT ?, stock - ?, ?, 0, stock, 'Stock restored due to order cancellation'
                                    FROM products WHERE id = ?
                                ")->execute([$item['product_id'], $item['quantity'], $item['quantity'], $item['product_id']]);
                            }

                            // Free delivery boy if busy
                            if ($orderData['delivery_boy_id']) {
                                $pdo->prepare("UPDATE delivery_boys SET availability = 'online' WHERE id = ?")->execute([$orderData['delivery_boy_id']]);
                            }
                        }

                        // If status is delivered, mark paid if COD
                        if ($newStatus === 'delivered') {
                            $pdo->prepare("UPDATE orders SET payment_status = 'paid' WHERE id = ? AND payment_status != 'paid'")->execute([$orderId]);
                            // Free delivery boy
                            if ($orderData['delivery_boy_id']) {
                                $pdo->prepare("UPDATE delivery_boys SET availability = 'online' WHERE id = ?")->execute([$orderData['delivery_boy_id']]);
                            }
                        }

                        $pdo->commit();
                        $successMsg = 'Order status updated successfully!';
                    } else {
                        throw new Exception('Order not found.');
                    }
                } catch (Exception $e) {
                    $pdo->rollBack();
                    $errorMsg = $e->getMessage();
                }
            } else {
                $errorMsg = 'Invalid order status selected.';
            }
        }
    }
}

// ----------------------------------------------------
// FETCH ORDER DETAILS
// ----------------------------------------------------
$stmt = $pdo->prepare("
    SELECT o.*, 
           u.name AS customer_name, u.email AS customer_email, u.phone AS customer_phone,
           a.full_name AS addr_name, a.phone AS addr_phone, a.house, a.street, a.area, a.city, a.state, a.pincode, a.landmark,
           db.name AS rider_name, db.phone AS rider_phone, db.employee_id AS rider_emp_id
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    LEFT JOIN addresses a ON o.address_id = a.id
    LEFT JOIN delivery_boys db ON o.delivery_boy_id = db.id
    WHERE o.id = ? LIMIT 1
");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    echo '<div class="alert alert-danger m-3">Order not found.</div>';
    include 'includes/admin-footer.php';
    exit;
}

// Fetch order items
$stmtItems = $pdo->prepare("
    SELECT oi.*, p.image 
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$stmtItems->execute([$orderId]);
$items = $stmtItems->fetchAll();

// Fetch status timeline
$stmtTimeline = $pdo->prepare("SELECT * FROM order_status_history WHERE order_id = ? ORDER BY created_at ASC");
$stmtTimeline->execute([$orderId]);
$timeline = $stmtTimeline->fetchAll();

// Fetch active riders for assignment
$riders = $pdo->query("SELECT id, name, employee_id, availability FROM delivery_boys WHERE status = 'active'")->fetchAll();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Order <?php echo htmlspecialchars($order['order_number']); ?></h1>
        <p class="page-subtitle">Customer order summary and fulfillment details.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-admin-outline" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print Invoice</button>
        <button class="btn btn-admin-primary" data-bs-toggle="modal" data-bs-target="#updateStatusModal"><i class="bi bi-arrow-repeat me-1"></i>Update Status</button>
    </div>
</div>

<?php if ($successMsg): ?>
    <div class="alert alert-success alert-dismissible fade show mb-3">
        <?php echo htmlspecialchars($successMsg); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if ($errorMsg): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-3">
        <?php echo htmlspecialchars($errorMsg); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-8">
        <!-- Customer details -->
        <div class="panel-card mb-3">
            <div class="section-heading">
                <h3>Customer Details</h3>
                <?php
                $badgeClass = 'badge-warning';
                if ($order['order_status'] === 'delivered') $badgeClass = 'badge-success';
                elseif ($order['order_status'] === 'cancelled') $badgeClass = 'badge-danger';
                elseif (in_array($order['order_status'], ['picked_up', 'out_for_delivery'])) $badgeClass = 'badge-info';
                ?>
                <span class="badge-status <?php echo $badgeClass; ?>"><?php echo ucfirst(str_replace('_', ' ', $order['order_status'])); ?></span>
            </div>
            <div class="row g-3">
                <div class="col-md-6"><strong>Name:</strong><div><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></div></div>
                <div class="col-md-6"><strong>Email:</strong><div><?php echo htmlspecialchars($order['customer_email'] ?? 'N/A'); ?></div></div>
                <div class="col-md-6"><strong>Phone:</strong><div><?php echo htmlspecialchars($order['customer_phone'] ?? 'N/A'); ?></div></div>
                <div class="col-md-6"><strong>Address:</strong>
                    <div>
                        <?php 
                        $addressParts = array_filter([
                            $order['house'], $order['street'], $order['area'], 
                            $order['city'], $order['state'], $order['pincode']
                        ]);
                        $fullAddr = implode(', ', $addressParts);
                        echo htmlspecialchars($fullAddr ?: 'N/A');
                        if ($order['landmark']) {
                            echo '<br><small class="text-muted">Landmark: ' . htmlspecialchars($order['landmark']) . '</small>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items -->
        <div class="panel-card">
            <div class="section-heading">
                <h3>Order Items</h3>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr><th>Product</th><th>Qty</th><th>Unit Price</th><th>Discount</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): 
                            $pimage = !empty($item['image']) ? '../assets/uploads/products/' . htmlspecialchars($item['image']) : 'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=80&q=80';
                        ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?php echo $pimage; ?>" class="product-thumb" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                                        <?php echo htmlspecialchars($item['product_name']); ?>
                                    </div>
                                </td>
                                <td><?php echo (int)$item['quantity']; ?></td>
                                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                <td>₹0.00</td>
                                <td><strong>₹<?php echo number_format($item['total'], 2); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Price Summary -->
        <div class="panel-card mb-3">
            <div class="section-heading"><h3>Price Summary</h3></div>
            <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong>₹<?php echo number_format($order['subtotal'], 2); ?></strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Discount</span><strong>-₹<?php echo number_format($order['discount'], 2); ?></strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Delivery Fee</span><strong>₹<?php echo number_format($order['delivery_fee'], 2); ?></strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Tax</span><strong>₹<?php echo number_format($order['tax'], 2); ?></strong></div>
            <hr>
            <div class="d-flex justify-content-between text-success fw-bold"><span>Grand Total</span><strong>₹<?php echo number_format($order['total'], 2); ?></strong></div>
            <div class="d-flex justify-content-between mt-2 small text-muted"><span>Payment Method</span><span><?php echo htmlspecialchars(strtoupper($order['payment_method'] ?? 'N/A')); ?></span></div>
            <div class="d-flex justify-content-between small text-muted"><span>Payment Status</span><span class="<?php echo $order['payment_status'] === 'paid' ? 'text-success' : 'text-warning'; ?>"><?php echo ucfirst($order['payment_status'] ?? 'pending'); ?></span></div>
        </div>

        <!-- Rider Assignment details -->
        <div class="panel-card mb-3">
            <div class="section-heading"><h3>Delivery Rider</h3></div>
            <?php if ($order['rider_name']): ?>
                <div class="mb-1"><strong>Rider:</strong> <?php echo htmlspecialchars($order['rider_name']); ?> (<?php echo htmlspecialchars($order['rider_emp_id']); ?>)</div>
                <div class="mb-2"><strong>Phone:</strong> <?php echo htmlspecialchars($order['rider_phone']); ?></div>
            <?php else: ?>
                <div class="alert alert-warning py-2 mb-2" style="font-size: 0.85rem;">No delivery boy assigned yet.</div>
            <?php endif; ?>

            <?php if (!in_array($order['order_status'], ['delivered', 'cancelled'])): ?>
                <button class="btn btn-sm btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#assignRiderModal">
                    <?php echo $order['rider_name'] ? 'Change Rider' : 'Assign Rider'; ?>
                </button>
            <?php endif; ?>
        </div>

        <!-- Timeline -->
        <div class="panel-card">
            <div class="section-heading"><h3>Order Timeline</h3></div>
            <ul class="timeline-list" style="list-style: none; padding-left: 0;">
                <?php if (empty($timeline)): ?>
                    <li class="text-muted small">No status entries found.</li>
                <?php else: ?>
                    <?php foreach ($timeline as $t): ?>
                        <li class="mb-2 pb-2 border-bottom">
                            <span class="fw-bold d-block" style="font-size: 0.9rem;"><?php echo statusLabel($t['status']); ?></span>
                            <small class="text-muted"><?php echo date('d M Y h:i A', strtotime($t['created_at'])); ?></small>
                            <?php if ($t['comment']): ?>
                                <div class="small text-muted italic" style="font-style: italic;">"<?php echo htmlspecialchars($t['comment']); ?>"</div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<!-- UPDATE STATUS MODAL -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" class="modal-content">
            <?php echo csrfTokenInput(); ?>
            <input type="hidden" name="action" value="update_status">
            <div class="modal-header">
                <h5 class="modal-title">Update Order Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-start">
                <div class="mb-3">
                    <label class="form-label">New Status</label>
                    <select name="status" class="form-select">
                        <?php 
                        $statuses = ['pending', 'confirmed', 'preparing', 'ready_for_pickup', 'picked_up', 'out_for_delivery', 'delivered', 'cancelled'];
                        foreach ($statuses as $st): ?>
                            <option value="<?php echo $st; ?>" <?php echo $order['order_status'] === $st ? 'selected' : ''; ?>>
                                <?php echo ucfirst(str_replace('_', ' ', $st)); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Comments / Notes</label>
                    <textarea name="comment" class="form-control" rows="3" placeholder="Enter reason or comments for this status update..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-admin-primary">Save Status</button>
            </div>
        </form>
    </div>
</div>

<!-- ASSIGN RIDER MODAL -->
<div class="modal fade" id="assignRiderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" class="modal-content">
            <?php echo csrfTokenInput(); ?>
            <input type="hidden" name="action" value="assign_rider">
            <div class="modal-header">
                <h5 class="modal-title">Assign Delivery Rider</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-start">
                <label class="form-label">Select Active Rider</label>
                <select name="delivery_boy_id" class="form-select" required>
                    <option value="" disabled selected>Choose rider...</option>
                    <?php foreach ($riders as $r): ?>
                        <option value="<?php echo $r['id']; ?>" <?php echo $order['delivery_boy_id'] == $r['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($r['name']); ?> (<?php echo htmlspecialchars($r['employee_id']); ?>) — <?php echo ucfirst($r['availability']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-admin-primary">Assign</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
