<?php
$pageTitle = 'Categories';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Helper to generate unique slug
function createSlug($name, $pdo, $excludeId = 0) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE slug = ? AND id != ?");
    $stmt->execute([$slug, $excludeId]);
    $count = (int)$stmt->fetchColumn();
    if ($count > 0) {
        $slug .= '-' . time();
    }
    return $slug;
}

// ----------------------------------------------------
// FORM ACTION HANDLERS (CSRF Protected)
// ----------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $action = $_POST['action'] ?? '';

        // ADD CATEGORY
        if ($action === 'add') {
            $name = sanitizeInput($_POST['name'] ?? '');
            $displayOrder = (int)($_POST['display_order'] ?? 0);
            $description = sanitizeInput($_POST['description'] ?? '');
            $status = sanitizeInput($_POST['status'] ?? 'active') === 'Active' ? 'active' : 'inactive';
            
            if (empty($name)) {
                $errorMsg = 'Category name is required.';
            } else {
                // Check unique name
                $chk = $pdo->prepare("SELECT id FROM categories WHERE name = ? LIMIT 1");
                $chk->execute([$name]);
                if ($chk->fetch()) {
                    $errorMsg = 'Category with this name already exists.';
                } else {
                    $slug = createSlug($name, $pdo);
                    $imageName = null;

                    // Handle Image Upload
                    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                            $imageName = 'cat_' . time() . '.' . $ext;
                            $target = __DIR__ . '/../assets/uploads/categories/';
                            if (!is_dir($target)) mkdir($target, 0755, true);
                            move_uploaded_file($_FILES['image']['tmp_name'], $target . $imageName);
                        }
                    }

                    $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description, image, display_order, status) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $slug, $description, $imageName, $displayOrder, $status]);
                    $successMsg = 'Category added successfully!';
                }
            }
        }
        
        // EDIT CATEGORY
        elseif ($action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $name = sanitizeInput($_POST['name'] ?? '');
            $displayOrder = (int)($_POST['display_order'] ?? 0);
            $description = sanitizeInput($_POST['description'] ?? '');
            $status = sanitizeInput($_POST['status'] ?? 'active') === 'Active' ? 'active' : 'inactive';

            if (empty($name) || !$id) {
                $errorMsg = 'Invalid category details.';
            } else {
                // Check name uniqueness excluding self
                $chk = $pdo->prepare("SELECT id FROM categories WHERE name = ? AND id != ? LIMIT 1");
                $chk->execute([$name, $id]);
                if ($chk->fetch()) {
                    $errorMsg = 'Another category with this name already exists.';
                } else {
                    $slug = createSlug($name, $pdo, $id);
                    
                    // Fetch existing image
                    $stmt = $pdo->prepare("SELECT image FROM categories WHERE id = ?");
                    $stmt->execute([$id]);
                    $imageName = $stmt->fetchColumn() ?: null;

                    // Handle Image Replacement
                    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                            // Delete old image
                            if ($imageName && file_exists(__DIR__ . '/../assets/uploads/categories/' . $imageName)) {
                                @unlink(__DIR__ . '/../assets/uploads/categories/' . $imageName);
                            }
                            $imageName = 'cat_' . time() . '.' . $ext;
                            $target = __DIR__ . '/../assets/uploads/categories/';
                            if (!is_dir($target)) mkdir($target, 0755, true);
                            move_uploaded_file($_FILES['image']['tmp_name'], $target . $imageName);
                        }
                    }

                    $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, description = ?, image = ?, display_order = ?, status = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$name, $slug, $description, $imageName, $displayOrder, $status, $id]);
                    $successMsg = 'Category updated successfully!';
                }
            }
        }

        // DELETE CATEGORY
        elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id) {
                // Check if products exist under this category
                $chk = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
                $chk->execute([$id]);
                $prodCount = (int)$chk->fetchColumn();

                if ($prodCount > 0) {
                    $errorMsg = 'Cannot delete category. It contains ' . $prodCount . ' products. Reassign or delete the products first.';
                } else {
                    // Fetch existing image to delete file
                    $stmt = $pdo->prepare("SELECT image FROM categories WHERE id = ?");
                    $stmt->execute([$id]);
                    $imageName = $stmt->fetchColumn();
                    if ($imageName && file_exists(__DIR__ . '/../assets/uploads/categories/' . $imageName)) {
                        @unlink(__DIR__ . '/../assets/uploads/categories/' . $imageName);
                    }

                    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
                    $stmt->execute([$id]);
                    $successMsg = 'Category deleted successfully!';
                }
            }
        }
    }
}

// ----------------------------------------------------
// SEARCH, FILTER & QUERY EXECUTION
// ----------------------------------------------------
$search = sanitizeInput($_GET['search'] ?? '');
$statusFilter = sanitizeInput($_GET['status'] ?? 'all');
$sort = sanitizeInput($_GET['sort'] ?? 'newest');

$sql = "SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS prod_count FROM categories c WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (c.name LIKE ? OR c.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($statusFilter === 'active') {
    $sql .= " AND c.status = 'active'";
} elseif ($statusFilter === 'inactive') {
    $sql .= " AND c.status = 'inactive'";
}

if ($sort === 'oldest') {
    $sql .= " ORDER BY c.created_at ASC";
} elseif ($sort === 'az') {
    $sql .= " ORDER BY c.name ASC";
} else {
    $sql .= " ORDER BY c.display_order ASC, c.created_at DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$categories = $stmt->fetchAll();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Categories</h1>
        <p class="page-subtitle">Manage product categories and groupings.</p>
    </div>
    <button class="btn btn-admin-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="bi bi-plus-lg me-2"></i>Add Category
    </button>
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
    <div class="col-md-5 px-0">
        <input type="text" name="search" class="search-box" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search categories...">
    </div>
    <div class="col-md-3 px-0">
        <select name="status" class="form-select filter-box" onchange="this.form.submit()">
            <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>Status: All</option>
            <option value="active" <?php echo $statusFilter === 'active' ? 'selected' : ''; ?>>Active</option>
            <option value="inactive" <?php echo $statusFilter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
        </select>
    </div>
    <div class="col-md-2 px-0">
        <select name="sort" class="form-select filter-box" onchange="this.form.submit()">
            <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
            <option value="oldest" <?php echo $sort === 'oldest' ? 'selected' : ''; ?>>Oldest</option>
            <option value="az" <?php echo $sort === 'az' ? 'selected' : ''; ?>>A-Z</option>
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
                    <th>Category Name</th>
                    <th>Slug</th>
                    <th>Display Order</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr><td colspan="8" class="text-center py-4 text-muted">No categories found.</td></tr>
                <?php else: ?>
                    <?php foreach ($categories as $cat): 
                        $img = !empty($cat['image']) ? '../assets/uploads/categories/' . htmlspecialchars($cat['image']) : 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=120&q=80';
                    ?>
                        <tr>
                            <td><img src="<?php echo $img; ?>" class="product-thumb" alt="<?php echo htmlspecialchars($cat['name']); ?>"></td>
                            <td><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($cat['slug']); ?></td>
                            <td><?php echo (int)$cat['display_order']; ?></td>
                            <td><?php echo (int)$cat['prod_count']; ?></td>
                            <td>
                                <span class="badge-status <?php echo $cat['status'] === 'active' ? 'badge-success' : 'badge-secondary'; ?>">
                                    <?php echo ucfirst($cat['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($cat['created_at'])); ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <!-- Edit Trigger Button -->
                                    <button class="icon-btn" title="Edit" data-bs-toggle="modal" data-bs-target="#editCategoryModal<?php echo $cat['id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    
                                    <!-- Delete Trigger Button -->
                                    <button class="icon-btn text-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal<?php echo $cat['id']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- EDIT MODAL -->
                                <div class="modal fade" id="editCategoryModal<?php echo $cat['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <form method="post" enctype="multipart/form-data" class="modal-content">
                                            <?php echo csrfTokenInput(); ?>
                                            <input type="hidden" name="action" value="edit">
                                            <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Category</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Category Name</label>
                                                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($cat['name']); ?>" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Display Order</label>
                                                        <input type="number" name="display_order" class="form-control" value="<?php echo $cat['display_order']; ?>">
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Category Image</label>
                                                        <input type="file" name="image" class="form-control" accept="image/*">
                                                        <small class="text-muted">Leave empty to keep existing image</small>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Description</label>
                                                        <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($cat['description'] ?? ''); ?></textarea>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Status</label>
                                                        <select name="status" class="form-select">
                                                            <option <?php echo $cat['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                                            <option <?php echo $cat['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-admin-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- DELETE MODAL -->
                                <div class="modal fade" id="deleteCategoryModal<?php echo $cat['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="post" class="modal-content">
                                            <?php echo csrfTokenInput(); ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Delete Category</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <p>Are you sure you want to delete the category <strong><?php echo htmlspecialchars($cat['name']); ?></strong>?</p>
                                                <p class="text-danger small"><i class="bi bi-exclamation-triangle"></i> This action cannot be undone.</p>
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

<!-- ADD CATEGORY MODAL -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form method="post" enctype="multipart/form-data" class="modal-content">
      <?php echo csrfTokenInput(); ?>
      <input type="hidden" name="action" value="add">
      <div class="modal-header">
        <h5 class="modal-title" id="addCategoryModalLabel">Add Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Dairy & Bread" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Display Order</label>
                <input type="number" name="display_order" class="form-control" value="0">
            </div>
            <div class="col-12">
                <label class="form-label">Category Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Brief category description..."></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-admin-primary">Save Category</button>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
