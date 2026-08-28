<?php
$pageTitle = 'Customers';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Handle Status Toggle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_status') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $newStatus = sanitizeInput($_POST['status'] ?? 'active');
        $newStatus = ($newStatus === 'active') ? 'active' : 'inactive';

        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $id]);
            $successMsg = 'Customer status updated successfully!';
        }
    }
}

// ----------------------------------------------------
// FETCH CUSTOMERS STATS
// ----------------------------------------------------
$totalCust = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$newCust = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn();
$activeCust = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn();
$inactiveCust = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE status = 'inactive'")->fetchColumn();

// ----------------------------------------------------
// QUERY WITH FILTERS & SEARCH
// ----------------------------------------------------
$search = sanitizeInput($_GET['search'] ?? '');
$statusFilter = sanitizeInput($_GET['status'] ?? 'all');

$sql = "SELECT u.*, 
               (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS order_count,
               (SELECT COALESCE(SUM(total), 0) FROM orders o WHERE o.user_id = u.id AND (o.payment_status = 'paid' OR o.order_status = 'delivered')) AS total_spend
        FROM users u 
        WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($statusFilter === 'active') {
    $sql .= " AND u.status = 'active'";
} elseif ($statusFilter === 'inactive') {
    $sql .= " AND u.status = 'inactive'";
}

$sql .= " ORDER BY u.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$customers = $stmt->fetchAll();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Customers</h1>
        <p class="page-subtitle">Track customer acquisition and activity across the platform.</p>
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

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Total Customers</div><h3 class="stat-value"><?php echo $totalCust; ?></h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">New Customers (30d)</div><h3 class="stat-value"><?php echo $newCust; ?></h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Active</div><h3 class="stat-value"><?php echo $activeCust; ?></h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Inactive</div><h3 class="stat-value"><?php echo $inactiveCust; ?></h3></div></div>
</div>

<form method="get" class="toolbar">
    <div class="col-md-5 px-0">
        <input type="text" name="search" class="search-box" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search customer by name/email/phone...">
    </div>
    <div class="col-md-3 px-0">
        <select name="status" class="form-select filter-box" onchange="this.form.submit()">
            <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>Status: All</option>
            <option value="active" <?php echo $statusFilter === 'active' ? 'selected' : ''; ?>>Active</option>
            <option value="inactive" <?php echo $statusFilter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
        </select>
    </div>
    <button type="submit" class="btn btn-admin-outline"><i class="bi bi-search"></i></button>
</form>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Profile</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Orders</th>
                    <th>Spending</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($customers)): ?>
                    <tr><td colspan="8" class="text-center py-4 text-muted">No customers found.</td></tr>
                <?php else: ?>
                    <?php foreach ($customers as $c): 
                        $img = !empty($c['profile_image']) ? '../assets/uploads/profiles/' . htmlspecialchars($c['profile_image']) : 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=100&q=80';
                    ?>
                        <tr>
                            <td><img src="<?php echo $img; ?>" class="avatar-sm" alt="User"></td>
                            <td><strong><?php echo htmlspecialchars($c['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($c['email']); ?></td>
                            <td><?php echo htmlspecialchars($c['phone']); ?></td>
                            <td><?php echo (int)$c['order_count']; ?></td>
                            <td><strong>₹<?php echo number_format($c['total_spend'], 2); ?></strong></td>
                            <td>
                                <form method="post" class="d-inline">
                                    <?php echo csrfTokenInput(); ?>
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                                    <input type="hidden" name="status" value="<?php echo $c['status'] === 'active' ? 'inactive' : 'active'; ?>">
                                    <button type="submit" class="border-0 bg-transparent p-0">
                                        <span class="badge-status <?php echo $c['status'] === 'active' ? 'badge-success' : 'badge-secondary'; ?>" style="cursor: pointer;">
                                            <?php echo ucfirst($c['status']); ?>
                                        </span>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <a href="customer-details.php?id=<?php echo $c['id']; ?>" class="btn btn-admin-outline btn-sm">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
