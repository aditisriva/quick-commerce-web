<?php
$pageTitle = 'Customer Details';
include '../config/database.php';
include 'includes/admin-header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    echo '<div class="alert alert-danger m-3">Invalid customer ID.</div>';
    include 'includes/admin-footer.php';
    exit;
}

// Fetch customer basic details & aggregations
$stmt = $pdo->prepare("
    SELECT u.*, 
           (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS order_count,
           (SELECT COALESCE(SUM(total), 0) FROM orders o WHERE o.user_id = u.id AND (o.payment_status = 'paid' OR o.order_status = 'delivered')) AS total_spend
    FROM users u 
    WHERE u.id = ? LIMIT 1
");
$stmt->execute([$id]);
$customer = $stmt->fetch();

if (!$customer) {
    echo '<div class="alert alert-danger m-3">Customer not found.</div>';
    include 'includes/admin-footer.php';
    exit;
}

// Fetch customer address list
$stmtAddr = $pdo->prepare("SELECT * FROM addresses WHERE user_id = ?");
$stmtAddr->execute([$id]);
$addresses = $stmtAddr->fetchAll();

// Fetch customer order list
$stmtOrders = $pdo->prepare("
    SELECT o.id, o.order_number, o.total, o.order_status, o.created_at,
           (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
    FROM orders o
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
");
$stmtOrders->execute([$id]);
$orders = $stmtOrders->fetchAll();

$img = !empty($customer['profile_image']) ? '../assets/uploads/profiles/' . htmlspecialchars($customer['profile_image']) : 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80';
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Customer Profile</h1>
        <p class="page-subtitle">Detailed customer activity and order history.</p>
    </div>
    <a href="customers.php" class="btn btn-admin-outline"><i class="bi bi-arrow-left me-1"></i>Back to List</a>
</div>

<div class="row g-3">
    <!-- Profile Card -->
    <div class="col-lg-4">
        <div class="panel-card text-center mb-3">
            <img src="<?php echo $img; ?>" class="avatar-lg mb-3" alt="<?php echo htmlspecialchars($customer['name']); ?>" style="width:120px;height:120px;object-fit:cover;border-radius:50%;">
            <h4 class="mb-1"><?php echo htmlspecialchars($customer['name']); ?></h4>
            <p class="text-muted mb-3"><?php echo htmlspecialchars($customer['email']); ?></p>
            <div class="d-grid gap-2 text-start">
                <div><strong>Phone:</strong> <?php echo htmlspecialchars($customer['phone'] ?: 'N/A'); ?></div>
                <div><strong>Joined:</strong> <?php echo date('d M Y', strtotime($customer['created_at'])); ?></div>
                <div><strong>Status:</strong> <span class="badge bg-<?php echo $customer['status'] === 'active' ? 'success' : 'secondary'; ?>"><?php echo ucfirst($customer['status']); ?></span></div>
                <div><strong>Orders Placed:</strong> <?php echo (int)$customer['order_count']; ?></div>
                <div><strong>Total Spend:</strong> ₹<?php echo number_format($customer['total_spend'], 2); ?></div>
            </div>
        </div>

        <!-- Address List Panel -->
        <div class="panel-card">
            <div class="section-heading"><h3>Saved Addresses</h3></div>
            <?php if (empty($addresses)): ?>
                <div class="text-muted small">No saved addresses found.</div>
            <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($addresses as $addr): ?>
                        <li class="list-group-item px-0 py-2">
                            <span class="badge bg-light text-dark mb-1"><?php echo htmlspecialchars(ucfirst($addr['address_type'] ?? 'Home')); ?></span>
                            <div class="small fw-semibold"><?php echo htmlspecialchars($addr['full_name']); ?> (<?php echo htmlspecialchars($addr['phone']); ?>)</div>
                            <div class="small text-muted">
                                <?php 
                                $parts = array_filter([$addr['house'], $addr['street'], $addr['area'], $addr['city'], $addr['state'], $addr['pincode']]);
                                echo htmlspecialchars(implode(', ', $parts));
                                if ($addr['landmark']) echo '<br>Landmark: ' . htmlspecialchars($addr['landmark']);
                                ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <!-- Orders History -->
    <div class="col-lg-8">
        <div class="panel-card">
            <div class="section-heading"><h3>Order History</h3></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Items</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr><td colspan="6" class="text-center py-3 text-muted">No orders placed yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($o['order_number']); ?></strong></td>
                                    <td><?php echo (int)$o['item_count']; ?> items</td>
                                    <td><?php echo date('d M Y', strtotime($o['created_at'])); ?></td>
                                    <td>₹<?php echo number_format($o['total'], 2); ?></td>
                                    <td>
                                        <?php
                                        $badgeClass = 'badge-warning';
                                        if ($o['order_status'] === 'delivered') $badgeClass = 'badge-success';
                                        elseif ($o['order_status'] === 'cancelled') $badgeClass = 'badge-danger';
                                        elseif (in_array($o['order_status'], ['picked_up', 'out_for_delivery'])) $badgeClass = 'badge-info';
                                        ?>
                                        <span class="badge-status <?php echo $badgeClass; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $o['order_status'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="order-details.php?id=<?php echo $o['id']; ?>" class="btn btn-admin-outline btn-sm">Details</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
