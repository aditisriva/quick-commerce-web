<?php
$pageTitle = 'Inventory';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Handle manual stock updates (Add / Remove / Set)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $productId = (int)($_POST['product_id'] ?? 0);
        $updateType = sanitizeInput($_POST['update_type'] ?? 'add'); // 'add', 'remove', 'set'
        $quantity = (int)($_POST['quantity'] ?? 0);
        $reason = sanitizeInput($_POST['reason'] ?? 'Manual stock adjustment');
        $adminId = $_SESSION['admin_id'] ?? null;

        if ($productId > 0 && $quantity >= 0) {
            try {
                $pdo->beginTransaction();

                // Fetch current stock
                $stmt = $pdo->prepare("SELECT stock, minimum_stock FROM products WHERE id = ? FOR UPDATE");
                $stmt->execute([$productId]);
                $product = $stmt->fetch();

                if ($product) {
                    $prevStock = (int)$product['stock'];
                    $newStock = $prevStock;
                    $added = 0;
                    $removed = 0;

                    if ($updateType === 'add') {
                        $newStock = $prevStock + $quantity;
                        $added = $quantity;
                    } elseif ($updateType === 'remove') {
                        $newStock = $prevStock - $quantity;
                        $removed = $quantity;
                    } elseif ($updateType === 'set') {
                        $newStock = $quantity;
                        $diff = $newStock - $prevStock;
                        if ($diff > 0) $added = $diff;
                        else $removed = abs($diff);
                    }

                    if ($newStock < 0) {
                        throw new Exception('Stock quantity cannot be reduced below zero.');
                    }

                    // Update product stock
                    $upd = $pdo->prepare("UPDATE products SET stock = ?, updated_at = NOW() WHERE id = ?");
                    $upd->execute([$newStock, $productId]);

                    // Log to inventory history
                    $log = $pdo->prepare("
                        INSERT INTO inventory_history (product_id, previous_stock, quantity_added, quantity_removed, new_stock, reason, updated_by)
                        VALUES (?, ?, ?, ?, ?, ?, ?)
                    ");
                    $log->execute([$productId, $prevStock, $added, $removed, $newStock, $reason, $adminId]);

                    $pdo->commit();
                    $successMsg = 'Stock updated successfully!';
                } else {
                    throw new Exception('Product not found.');
                }
            } catch (Exception $e) {
                $pdo->rollBack();
                $errorMsg = $e->getMessage();
            }
        } else {
            $errorMsg = 'Please enter a valid stock quantity.';
        }
    }
}

// ----------------------------------------------------
// FETCH LIVE STOCK STATISTICS FOR THE STAT CARDS
// ----------------------------------------------------
$totalProducts = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$inStock = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE stock > minimum_stock")->fetchColumn();
$lowStock = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE stock <= minimum_stock AND stock > 0")->fetchColumn();
$outOfStock = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE stock = 0")->fetchColumn();

// ----------------------------------------------------
// FILTERS, SEARCH AND INVENTORY LISTING
// ----------------------------------------------------
$search = sanitizeInput($_GET['search'] ?? '');
$catFilter = (int)($_GET['category_id'] ?? 0);
$stockFilter = sanitizeInput($_GET['stock_status'] ?? 'all');

$sql = "SELECT p.id, p.name, p.sku, p.stock, p.minimum_stock, p.updated_at, c.name AS category_name
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (p.name LIKE ? OR p.sku LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($catFilter > 0) {
    $sql .= " AND p.category_id = ?";
    $params[] = $catFilter;
}

if ($stockFilter === 'instock') {
    $sql .= " AND p.stock > p.minimum_stock";
} elseif ($stockFilter === 'lowstock') {
    $sql .= " AND p.stock <= p.minimum_stock AND p.stock > 0";
} elseif ($stockFilter === 'outofstock') {
    $sql .= " AND p.stock = 0";
}

$sql .= " ORDER BY p.stock ASC, p.name ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$inventory = $stmt->fetchAll();

// Categories for filter
$categories = $pdo->query("SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC")->fetchAll();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Inventory</h1>
        <p class="page-subtitle">Track live stock and replenish products efficiently.</p>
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
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Total Products</div><h3 class="stat-value"><?php echo $totalProducts; ?></h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">In Stock</div><h3 class="stat-value"><?php echo $inStock; ?></h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Low Stock</div><h3 class="stat-value"><?php echo $lowStock; ?></h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Out of Stock</div><h3 class="stat-value"><?php echo $outOfStock; ?></h3></div></div>
</div>

<form method="get" class="toolbar">
    <div class="col-md-4 px-0">
        <input type="text" name="search" class="search-box" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search inventory by name/SKU...">
    </div>
    <div class="col-md-3 px-0">
        <select name="category_id" class="form-select filter-box" onchange="this.form.submit()">
            <option value="0">All Categories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo $catFilter === $c['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($c['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3 px-0">
        <select name="stock_status" class="form-select filter-box" onchange="this.form.submit()">
            <option value="all" <?php echo $stockFilter === 'all' ? 'selected' : ''; ?>>Stock status: All</option>
            <option value="instock" <?php echo $stockFilter === 'instock' ? 'selected' : ''; ?>>In Stock</option>
            <option value="lowstock" <?php echo $stockFilter === 'lowstock' ? 'selected' : ''; ?>>Low Stock</option>
            <option value="outofstock" <?php echo $stockFilter === 'outofstock' ? 'selected' : ''; ?>>Out of Stock</option>
        </select>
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
                    <th>Category</th>
                    <th>Current Stock</th>
                    <th>Minimum</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($inventory)): ?>
                    <tr><td colspan="8" class="text-center py-4 text-muted">No inventory records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($inventory as $item): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
                            <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars($item['sku']); ?></span></td>
                            <td><?php echo htmlspecialchars($item['category_name']); ?></td>
                            <td><strong><?php echo $item['stock']; ?></strong></td>
                            <td><?php echo $item['minimum_stock']; ?></td>
                            <td>
                                <?php if ($item['stock'] == 0): ?>
                                    <span class="badge-status badge-danger">Out of Stock</span>
                                <?php elseif ($item['stock'] <= $item['minimum_stock']): ?>
                                    <span class="badge-status badge-warning">Low Stock</span>
                                <?php else: ?>
                                    <span class="badge-status badge-success">In Stock</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d M Y h:i A', strtotime($item['updated_at'])); ?></td>
                            <td>
                                <button class="btn btn-admin-outline btn-sm" data-bs-toggle="modal" data-bs-target="#updateStockModal<?php echo $item['id']; ?>">
                                    Update Stock
                                </button>

                                <!-- UPDATE STOCK MODAL -->
                                <div class="modal fade" id="updateStockModal<?php echo $item['id']; ?>" tabindex="-1" aria-hidden="true">
                                  <div class="modal-dialog modal-dialog-centered">
                                    <form method="post" class="modal-content">
                                      <?php echo csrfTokenInput(); ?>
                                      <input type="hidden" name="action" value="update_stock">
                                      <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                      <div class="modal-header">
                                        <h5 class="modal-title">Update Stock: <?php echo htmlspecialchars($item['name']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                      </div>
                                      <div class="modal-body text-start">
                                        <div class="mb-3">
                                            <label class="form-label">Current Stock</label>
                                            <input type="text" class="form-control" value="<?php echo $item['stock']; ?>" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Adjustment Type</label>
                                            <select name="update_type" class="form-select">
                                                <option value="add">Add Stock (+)</option>
                                                <option value="remove">Remove Stock (-)</option>
                                                <option value="set">Set Absolute Stock (=)</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Quantity</label>
                                            <input type="number" name="quantity" class="form-control" min="0" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Reason</label>
                                            <input type="text" name="reason" class="form-control" placeholder="e.g. Purchase order, manual audit, damaged goods" required>
                                        </div>
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-admin-primary">Apply Update</button>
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
