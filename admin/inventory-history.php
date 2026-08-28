<?php
$pageTitle = 'Inventory History';
include '../config/database.php';
include 'includes/admin-header.php';

// ----------------------------------------------------
// FILTERS & SEARCH
// ----------------------------------------------------
$search = sanitizeInput($_GET['search'] ?? '');
$adminFilter = (int)($_GET['admin_id'] ?? 0);
$dateFilter = sanitizeInput($_GET['date'] ?? '');

$sql = "SELECT ih.*, p.name AS product_name, p.sku AS product_sku, a.name AS admin_name
        FROM inventory_history ih
        JOIN products p ON ih.product_id = p.id
        LEFT JOIN admins a ON ih.updated_by = a.id
        WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (p.name LIKE ? OR p.sku LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($adminFilter > 0) {
    $sql .= " AND ih.updated_by = ?";
    $params[] = $adminFilter;
}

if (!empty($dateFilter)) {
    $sql .= " AND DATE(ih.created_at) = ?";
    $params[] = $dateFilter;
}

$sql .= " ORDER BY ih.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$history = $stmt->fetchAll();

// Fetch admins for dropdown filter
$admins = $pdo->query("SELECT id, name FROM admins ORDER BY name ASC")->fetchAll();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Inventory History</h1>
        <p class="page-subtitle">Track all stock changes, adjustments, and replenishment activities.</p>
    </div>
</div>

<form method="get" class="toolbar">
    <div class="col-md-4 px-0">
        <input type="text" name="search" class="search-box" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search product name/SKU...">
    </div>
    <div class="col-md-3 px-0">
        <select name="admin_id" class="form-select filter-box" onchange="this.form.submit()">
            <option value="0">All Admins</option>
            <?php foreach ($admins as $adm): ?>
                <option value="<?php echo $adm['id']; ?>" <?php echo $adminFilter === $adm['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($adm['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3 px-0">
        <input type="date" name="date" class="form-control filter-box" value="<?php echo htmlspecialchars($dateFilter); ?>" onchange="this.form.submit()">
    </div>
    <button type="submit" class="btn btn-admin-outline"><i class="bi bi-search"></i></button>
</form>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Previous Stock</th>
                    <th>Added</th>
                    <th>Removed</th>
                    <th>New Stock</th>
                    <th>Reason</th>
                    <th>Updated By</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($history)): ?>
                    <tr><td colspan="9" class="text-center py-4 text-muted">No inventory logs found.</td></tr>
                <?php else: ?>
                    <?php foreach ($history as $log): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($log['product_name']); ?></strong></td>
                            <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars($log['product_sku']); ?></span></td>
                            <td><?php echo $log['previous_stock']; ?></td>
                            <td>
                                <?php if ($log['quantity_added'] > 0): ?>
                                    <span class="text-success fw-bold">+<?php echo $log['quantity_added']; ?></span>
                                <?php else: ?>
                                    <span class="text-muted">0</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($log['quantity_removed'] > 0): ?>
                                    <span class="text-danger fw-bold">-<?php echo $log['quantity_removed']; ?></span>
                                <?php else: ?>
                                    <span class="text-muted">0</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo $log['new_stock']; ?></strong></td>
                            <td><?php echo htmlspecialchars($log['reason'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($log['admin_name'] ?? 'System/Order'); ?></td>
                            <td><?php echo date('d M Y h:i A', strtotime($log['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
