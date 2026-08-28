<?php
$pageTitle = 'Products';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Handle Delete Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            // Fetch product image to delete file
            $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $imageName = $stmt->fetchColumn();
            if ($imageName && file_exists(__DIR__ . '/../assets/uploads/products/' . $imageName)) {
                @unlink(__DIR__ . '/../assets/uploads/products/' . $imageName);
            }

            // Delete product
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $successMsg = 'Product deleted successfully!';
        }
    }
}

// ----------------------------------------------------
// FILTERS & SEARCH
// ----------------------------------------------------
$search = sanitizeInput($_GET['search'] ?? '');
$catFilter = (int)($_GET['category_id'] ?? 0);
$stockFilter = sanitizeInput($_GET['stock'] ?? 'all');
$statusFilter = sanitizeInput($_GET['status'] ?? 'all');

$sql = "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (p.name LIKE ? OR p.sku LIKE ? OR p.brand LIKE ?)";
    $params[] = "%$search%";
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

if ($statusFilter === 'active') {
    $sql .= " AND p.status = 'active'";
} elseif ($statusFilter === 'inactive') {
    $sql .= " AND p.status = 'inactive'";
}

$sql .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Fetch categories for filter dropdown
$stmtCats = $pdo->query("SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC");
$categories = $stmtCats->fetchAll();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Products</h1>
        <p class="page-subtitle">Manage catalog items, pricing, and inventory status.</p>
    </div>
    <a href="product-add.php" class="btn btn-admin-primary"><i class="bi bi-plus-lg me-2"></i>Add Product</a>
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

<form method="get" class="toolbar">
    <div class="col-md-4 px-0">
        <input type="text" name="search" class="search-box" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search products by name/SKU/brand...">
    </div>
    <div class="col-md-2 px-0">
        <select name="category_id" class="form-select filter-box" onchange="this.form.submit()">
            <option value="0">Category: All</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo $catFilter === $c['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($c['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2 px-0">
        <select name="stock" class="form-select filter-box" onchange="this.form.submit()">
            <option value="all" <?php echo $stockFilter === 'all' ? 'selected' : ''; ?>>Stock: All</option>
            <option value="instock" <?php echo $stockFilter === 'instock' ? 'selected' : ''; ?>>In Stock</option>
            <option value="lowstock" <?php echo $stockFilter === 'lowstock' ? 'selected' : ''; ?>>Low Stock</option>
            <option value="outofstock" <?php echo $stockFilter === 'outofstock' ? 'selected' : ''; ?>>Out of Stock</option>
        </select>
    </div>
    <div class="col-md-2 px-0">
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
                    <th>Image</th>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th>Brand</th>
                    <th>MRP / Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="9" class="text-center py-4 text-muted">No products found.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $p): 
                        $img = !empty($p['image']) ? '../assets/uploads/products/' . htmlspecialchars($p['image']) : 'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=120&q=80';
                    ?>
                        <tr>
                            <td><img src="<?php echo $img; ?>" class="product-thumb" alt="<?php echo htmlspecialchars($p['name']); ?>"></td>
                            <td>
                                <strong><?php echo htmlspecialchars($p['name']); ?></strong>
                                <?php if ($p['featured']): ?>
                                    <span class="badge bg-primary text-white" style="font-size: 0.65rem;">Featured</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars($p['sku']); ?></span></td>
                            <td><?php echo htmlspecialchars($p['category_name']); ?></td>
                            <td><?php echo htmlspecialchars($p['brand'] ?: 'N/A'); ?></td>
                            <td>
                                <span class="text-decoration-line-through text-muted small">₹<?php echo number_format($p['mrp'], 2); ?></span><br>
                                <strong class="text-success">₹<?php echo number_format($p['selling_price'], 2); ?></strong>
                            </td>
                            <td>
                                <?php if ($p['stock'] == 0): ?>
                                    <span class="badge-status badge-danger">Out of Stock (0)</span>
                                <?php elseif ($p['stock'] <= $p['minimum_stock']): ?>
                                    <span class="badge-status badge-warning">Low Stock (<?php echo $p['stock']; ?>)</span>
                                <?php else: ?>
                                    <span class="badge-status badge-success"><?php echo $p['stock']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge-status <?php echo $p['status'] === 'active' ? 'badge-success' : 'badge-secondary'; ?>">
                                    <?php echo ucfirst($p['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="product-edit.php?id=<?php echo $p['id']; ?>" class="icon-btn" title="Edit"><i class="bi bi-pencil"></i></a>
                                    
                                    <!-- Delete Button Trigger -->
                                    <button class="icon-btn text-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteProdModal<?php echo $p['id']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- DELETE PRODUCT MODAL -->
                                <div class="modal fade" id="deleteProdModal<?php echo $p['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="post" class="modal-content">
                                            <?php echo csrfTokenInput(); ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Delete Product</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <p>Are you sure you want to delete the product <strong><?php echo htmlspecialchars($p['name']); ?></strong>?</p>
                                                <p class="text-danger small"><i class="bi bi-exclamation-triangle"></i> This will delete the product catalog listing permanently.</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger">Yes, Delete</button>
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
