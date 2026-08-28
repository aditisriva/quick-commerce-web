<?php
$pageTitle = 'Delivery Boy Details';
include '../config/database.php';
include 'includes/admin-header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    echo '<div class="alert alert-danger m-3">Invalid delivery boy ID.</div>';
    include 'includes/admin-footer.php';
    exit;
}

// Fetch rider profile details
$stmt = $pdo->prepare("SELECT * FROM delivery_boys WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$rider = $stmt->fetch();

if (!$rider) {
    echo '<div class="alert alert-danger m-3">Delivery rider not found.</div>';
    include 'includes/admin-footer.php';
    exit;
}

// Fetch total completed deliveries
$stmtCount = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE delivery_boy_id = ? AND order_status = 'delivered'");
$stmtCount->execute([$id]);
$completedDeliveries = (int)$stmtCount->fetchColumn();

// Fetch total earnings
$stmtEarnings = $pdo->prepare("SELECT COALESCE(SUM(total_earning), 0) FROM delivery_earnings WHERE delivery_boy_id = ?");
$stmtEarnings->execute([$id]);
$totalEarnings = (float)$stmtEarnings->fetchColumn();

// Fetch current active order
$stmtActive = $pdo->prepare("
    SELECT o.id, o.order_number, o.order_status, u.name AS customer_name 
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    WHERE o.delivery_boy_id = ? AND o.order_status IN ('ready_for_pickup', 'picked_up', 'out_for_delivery') 
    LIMIT 1
");
$stmtActive->execute([$id]);
$activeOrder = $stmtActive->fetch();

// Fetch recent assignments
$stmtHist = $pdo->prepare("
    SELECT o.id, o.order_number, o.order_status, o.created_at, u.name AS customer_name
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    WHERE o.delivery_boy_id = ?
    ORDER BY o.created_at DESC LIMIT 10
");
$stmtHist->execute([$id]);
$assignments = $stmtHist->fetchAll();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title"><?php echo htmlspecialchars($rider['name']); ?></h1>
        <p class="page-subtitle">Delivery boy profile, assigned orders and route analytics.</p>
    </div>
    <a href="delivery-boys.php" class="btn btn-admin-outline"><i class="bi bi-arrow-left me-1"></i>Back to List</a>
</div>

<div class="row g-3">
    <!-- Profile Card -->
    <div class="col-lg-4">
        <div class="panel-card text-center mb-3">
            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80" class="avatar-lg mb-3" alt="<?php echo htmlspecialchars($rider['name']); ?>" style="width:120px;height:120px;object-fit:cover;border-radius:50%;">
            <h4 class="mb-1"><?php echo htmlspecialchars($rider['name']); ?></h4>
            <p class="text-muted mb-3">Employee ID: <strong><?php echo htmlspecialchars($rider['employee_id']); ?></strong></p>
            <div class="d-grid gap-2 text-start">
                <div><strong>Phone:</strong> <?php echo htmlspecialchars($rider['phone']); ?></div>
                <div><strong>Email:</strong> <?php echo htmlspecialchars($rider['email']); ?></div>
                <div><strong>Vehicle Type:</strong> <?php echo htmlspecialchars($rider['vehicle_type'] ?: 'N/A'); ?></div>
                <div><strong>Vehicle Number:</strong> <?php echo htmlspecialchars($rider['vehicle_number'] ?: 'N/A'); ?></div>
                <div><strong>License:</strong> <?php echo htmlspecialchars($rider['license_number'] ?: 'N/A'); ?></div>
                <div><strong>Status:</strong> <span class="badge bg-<?php echo $rider['status'] === 'active' ? 'success' : 'secondary'; ?>"><?php echo ucfirst($rider['status']); ?></span></div>
                <div><strong>Availability:</strong> 
                    <?php if ($rider['availability'] === 'online'): ?>
                        <span class="badge bg-success">Online</span>
                    <?php elseif ($rider['availability'] === 'busy'): ?>
                        <span class="badge bg-warning text-dark">Busy</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Offline</span>
                    <?php endif; ?>
                </div>
                <div><strong>Deliveries:</strong> <?php echo $completedDeliveries; ?></div>
                <div><strong>Earnings:</strong> ₹<?php echo number_format($totalEarnings, 2); ?></div>
            </div>
        </div>

        <?php if ($activeOrder): ?>
            <!-- Active Assignment Panel -->
            <div class="panel-card">
                <div class="section-heading"><h3>Active Mission</h3></div>
                <div class="alert alert-info py-2 mb-2" style="font-size: 0.85rem;">
                    <strong>Order ID:</strong> <?php echo htmlspecialchars($activeOrder['order_number']); ?><br>
                    <strong>Customer:</strong> <?php echo htmlspecialchars($activeOrder['customer_name']); ?><br>
                    <strong>Status:</strong> <?php echo ucfirst(str_replace('_', ' ', $activeOrder['order_status'])); ?>
                </div>
                <a href="order-details.php?id=<?php echo $activeOrder['id']; ?>" class="btn btn-sm btn-admin-primary w-100">View Active Order</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Assignment History -->
    <div class="col-lg-8">
        <div class="panel-card">
            <div class="section-heading"><h3>Recent Assignments</h3></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($assignments)): ?>
                            <tr><td colspan="5" class="text-center py-3 text-muted">No assignments yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($assignments as $a): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($a['order_number']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($a['customer_name'] ?? 'Guest'); ?></td>
                                    <td><?php echo date('d M Y h:i A', strtotime($a['created_at'])); ?></td>
                                    <td>
                                        <?php
                                        $badgeClass = 'badge-warning';
                                        if ($a['order_status'] === 'delivered') $badgeClass = 'badge-success';
                                        elseif ($a['order_status'] === 'cancelled') $badgeClass = 'badge-danger';
                                        elseif (in_array($a['order_status'], ['picked_up', 'out_for_delivery'])) $badgeClass = 'badge-info';
                                        ?>
                                        <span class="badge-status <?php echo $badgeClass; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $a['order_status'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="order-details.php?id=<?php echo $a['id']; ?>" class="btn btn-admin-outline btn-sm">Details</a>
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
