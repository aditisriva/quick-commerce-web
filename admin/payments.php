<?php
$pageTitle = 'Payments';
include '../config/database.php';
include 'includes/admin-header.php';

// ----------------------------------------------------
// FETCH PAYMENTS SUMMARY STATS
// ----------------------------------------------------
$stmt = $pdo->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'paid'");
$totalPayments = (float)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'paid' AND payment_method = ?");
$stmt->execute(['UPI']);
$upiTotal = (float)$stmt->fetchColumn();

$stmt->execute(['Card']);
$cardTotal = (float)$stmt->fetchColumn();

$stmt->execute(['COD']);
$codTotal = (float)$stmt->fetchColumn();

// ----------------------------------------------------
// FILTERS & SEARCH QUERY
// ----------------------------------------------------
$search = sanitizeInput($_GET['search'] ?? '');
$methodFilter = sanitizeInput($_GET['method'] ?? 'all');
$statusFilter = sanitizeInput($_GET['status'] ?? 'all');

$sql = "SELECT p.*, o.order_number, u.name AS customer_name 
        FROM payments p
        JOIN orders o ON p.order_id = o.id
        JOIN users u ON p.user_id = u.id
        WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (p.transaction_id LIKE ? OR o.order_number LIKE ? OR u.name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($methodFilter !== 'all') {
    $sql .= " AND p.payment_method = ?";
    $params[] = $methodFilter;
}

if ($statusFilter !== 'all') {
    $sql .= " AND p.status = ?";
    $params[] = $statusFilter;
}

$sql .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$payments = $stmt->fetchAll();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Payments</h1>
        <p class="page-subtitle">Payment gateways, settlements, and reconciliation reports.</p>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="stat-label">Total Successful Payments</div><h3 class="stat-value">₹<?php echo number_format($totalPayments, 2); ?></h3></div></div>
    <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="stat-label">UPI Payments</div><h3 class="stat-value">₹<?php echo number_format($upiTotal, 2); ?></h3></div></div>
    <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="stat-label">Card Payments</div><h3 class="stat-value">₹<?php echo number_format($cardTotal, 2); ?></h3></div></div>
    <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="stat-label">COD Handed Over</div><h3 class="stat-value">₹<?php echo number_format($codTotal, 2); ?></h3></div></div>
</div>

<form method="get" class="toolbar">
    <div class="col-md-4 px-0">
        <input type="text" name="search" class="search-box" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search transaction ID/Order/Customer...">
    </div>
    <div class="col-md-3 px-0">
        <select name="method" class="form-select filter-box" onchange="this.form.submit()">
            <option value="all" <?php echo $methodFilter === 'all' ? 'selected' : ''; ?>>Payment Mode: All</option>
            <option value="UPI" <?php echo $methodFilter === 'UPI' ? 'selected' : ''; ?>>UPI</option>
            <option value="Card" <?php echo $methodFilter === 'Card' ? 'selected' : ''; ?>>Card</option>
            <option value="COD" <?php echo $methodFilter === 'COD' ? 'selected' : ''; ?>>COD</option>
        </select>
    </div>
    <div class="col-md-3 px-0">
        <select name="status" class="form-select filter-box" onchange="this.form.submit()">
            <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>Status: All</option>
            <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
            <option value="paid" <?php echo $statusFilter === 'paid' ? 'selected' : ''; ?>>Paid / Success</option>
            <option value="failed" <?php echo $statusFilter === 'failed' ? 'selected' : ''; ?>>Failed</option>
        </select>
    </div>
    <button type="submit" class="btn btn-admin-outline"><i class="bi bi-search"></i></button>
</form>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Transaction ID</th>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Mode</th>
                    <th>Date & Time</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payments)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No transactions found matching your criteria.</td></tr>
                <?php else: ?>
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($p['transaction_id'] ?: 'N/A'); ?></strong></td>
                            <td><a href="order-details.php?id=<?php echo $p['order_id']; ?>">#<?php echo htmlspecialchars($p['order_number']); ?></a></td>
                            <td><?php echo htmlspecialchars($p['customer_name']); ?></td>
                            <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars($p['payment_method']); ?></span></td>
                            <td><?php echo date('d M Y h:i A', strtotime($p['created_at'])); ?></td>
                            <td><strong>₹<?php echo number_format($p['amount'], 2); ?></strong></td>
                            <td>
                                <?php
                                $badgeClass = 'badge-secondary';
                                if ($p['status'] === 'paid') $badgeClass = 'badge-success';
                                elseif ($p['status'] === 'failed') $badgeClass = 'badge-danger';
                                elseif ($p['status'] === 'pending') $badgeClass = 'badge-warning';
                                ?>
                                <span class="badge-status <?php echo $badgeClass; ?>">
                                    <?php echo ucfirst($p['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
