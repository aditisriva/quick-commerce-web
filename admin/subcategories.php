<?php
$pageTitle = 'Sub Categories';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Helper to generate slug for subcategory
function createSubSlug($name, $categoryId, $pdo, $excludeId = 0) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM subcategories WHERE category_id = ? AND slug = ? AND id != ?");
    $stmt->execute([$categoryId, $slug, $excludeId]);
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

        // ADD SUBCATEGORY
        if ($action === 'add') {
            $name = sanitizeInput($_POST['name'] ?? '');
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $description = sanitizeInput($_POST['description'] ?? '');
            $status = sanitizeInput($_POST['status'] ?? 'active') === 'Active' ? 'active' : 'inactive';

            if (empty($name) || !$categoryId) {
                $errorMsg = 'Subcategory name and parent category are required.';
            } else {
                // Check if category exists
                $stmtCat = $pdo->prepare("SELECT id FROM categories WHERE id = ?");
                $stmtCat->execute([$categoryId]);
                if (!$stmtCat->fetch()) {
                    $errorMsg = 'Selected parent category does not exist.';
                } else {
                    // Check duplicate subcategory name under same parent
                    $chk = $pdo->prepare("SELECT id FROM subcategories WHERE category_id = ? AND name = ? LIMIT 1");
                    $chk->execute([$categoryId, $name]);
                    if ($chk->fetch()) {
                        $errorMsg = 'This subcategory already exists under the selected parent category.';
                    } else {
                        $slug = createSubSlug($name, $categoryId, $pdo);
                        $imageName = null;

                        // Image upload
                        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                                $imageName = 'sub_' . time() . '.' . $ext;
                                $target = __DIR__ . '/../assets/uploads/subcategories/';
                                if (!is_dir($target)) mkdir($target, 0755, true);
                                move_uploaded_file($_FILES['image']['tmp_name'], $target . $imageName);
                            }
                        }

                        $stmt = $pdo->prepare("INSERT INTO subcategories (category_id, name, slug, description, image, status) VALUES (?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$categoryId, $name, $slug, $description, $imageName, $status]);
                        $successMsg = 'Subcategory added successfully!';
                    }
                }
            }
        }

        // EDIT SUBCATEGORY
        elseif ($action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $name = sanitizeInput($_POST['name'] ?? '');
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $description = sanitizeInput($_POST['description'] ?? '');
            $status = sanitizeInput($_POST['status'] ?? 'active') === 'Active' ? 'active' : 'inactive';

            if (empty($name) || !$categoryId || !$id) {
                $errorMsg = 'All fields are required.';
            } else {
                $chk = $pdo->prepare("SELECT id FROM subcategories WHERE category_id = ? AND name = ? AND id != ? LIMIT 1");
                $chk->execute([$categoryId, $name, $id]);
                if ($chk->fetch()) {
                    $errorMsg = 'Another subcategory with this name already exists under the parent category.';
                } else {
                    $slug = createSubSlug($name, $categoryId, $pdo, $id);

                    // Fetch existing image
                    $stmt = $pdo->prepare("SELECT image FROM subcategories WHERE id = ?");
                    $stmt->execute([$id]);
                    $imageName = $stmt->fetchColumn() ?: null;

                    // Image replacement
                    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                            if ($imageName && file_exists(__DIR__ . '/../assets/uploads/subcategories/' . $imageName)) {
                                @unlink(__DIR__ . '/../assets/uploads/subcategories/' . $imageName);
                            }
                            $imageName = 'sub_' . time() . '.' . $ext;
                            $target = __DIR__ . '/../assets/uploads/subcategories/';
                            if (!is_dir($target)) mkdir($target, 0755, true);
                            move_uploaded_file($_FILES['image']['tmp_name'], $target . $imageName);
                        }
                    }

                    $stmt = $pdo->prepare("UPDATE subcategories SET category_id = ?, name = ?, slug = ?, description = ?, image = ?, status = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$categoryId, $name, $slug, $description, $imageName, $status, $id]);
                    $successMsg = 'Subcategory updated successfully!';
                }
            }
        }

        // DELETE SUBCATEGORY
        elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id) {
                // Check if products exist under this subcategory
                $chk = $pdo->prepare("SELECT COUNT(*) FROM products WHERE subcategory_id = ?");
                $chk->execute([$id]);
                $prodCount = (int)$chk->fetchColumn();

                if ($prodCount > 0) {
                    $errorMsg = 'Cannot delete subcategory. It contains ' . $prodCount . ' products.';
                } else {
                    // Fetch existing image to delete file
                    $stmt = $pdo->prepare("SELECT image FROM subcategories WHERE id = ?");
                    $stmt->execute([$id]);
                    $imageName = $stmt->fetchColumn();
                    if ($imageName && file_exists(__DIR__ . '/../assets/uploads/subcategories/' . $imageName)) {
                        @unlink(__DIR__ . '/../assets/uploads/subcategories/' . $imageName);
                    }

                    $stmt = $pdo->prepare("DELETE FROM subcategories WHERE id = ?");
                    $stmt->execute([$id]);
                    $successMsg = 'Subcategory deleted successfully!';
                }
            }
        }
    }
}

// ----------------------------------------------------
// FETCH RECORDS WITH FILTERS & PARENT CATEGORY JOIN
// ----------------------------------------------------
$search = sanitizeInput($_GET['search'] ?? '');

$sql = "SELECT s.*, c.name AS parent_name, 
               (SELECT COUNT(*) FROM products p WHERE p.subcategory_id = s.id) AS prod_count 
        FROM subcategories s 
        JOIN categories c ON s.category_id = c.id 
        WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (s.name LIKE ? OR c.name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY c.name ASC, s.name ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$subcategories = $stmt->fetchAll();

// Fetch active categories for select list
$stmtCats = $pdo->query("SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC");
$activeCategories = $stmtCats->fetchAll();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Sub Categories</h1>
        <p class="page-subtitle">Segment categories into specific product groups.</p>
    </div>
    <button class="btn btn-admin-primary" data-bs-toggle="modal" data-bs-target="#addSubCategoryModal">
        <i class="bi bi-plus-lg me-2"></i>Add Subcategory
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

<div class="toolbar">
    <form method="get" class="col-md-5 px-0 d-flex gap-2">
        <input type="text" name="search" class="search-box" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search subcategories or parent categories...">
        <button type="submit" class="btn btn-admin-outline"><i class="bi bi-search"></i></button>
    </form>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Subcategory</th>
                    <th>Parent Category</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($subcategories)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No subcategories found.</td></tr>
                <?php else: ?>
                    <?php foreach ($subcategories as $sub): 
                        $img = !empty($sub['image']) ? '../assets/uploads/subcategories/' . htmlspecialchars($sub['image']) : 'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=120&q=80';
                    ?>
                        <tr>
                            <td><img src="<?php echo $img; ?>" class="product-thumb" alt="<?php echo htmlspecialchars($sub['name']); ?>"></td>
                            <td><strong><?php echo htmlspecialchars($sub['name']); ?></strong></td>
                            <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars($sub['parent_name']); ?></span></td>
                            <td><?php echo (int)$sub['prod_count']; ?></td>
                            <td>
                                <span class="badge-status <?php echo $sub['status'] === 'active' ? 'badge-success' : 'badge-secondary'; ?>">
                                    <?php echo ucfirst($sub['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($sub['created_at'])); ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button class="icon-btn" title="Edit" data-bs-toggle="modal" data-bs-target="#editSubModal<?php echo $sub['id']; ?>"><i class="bi bi-pencil"></i></button>
                                    <button class="icon-btn text-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteSubModal<?php echo $sub['id']; ?>"><i class="bi bi-trash"></i></button>
                                </div>

                                <!-- EDIT SUBCATEGORY MODAL -->
                                <div class="modal fade" id="editSubModal<?php echo $sub['id']; ?>" tabindex="-1" aria-hidden="true">
                                  <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <form method="post" enctype="multipart/form-data" class="modal-content">
                                      <?php echo csrfTokenInput(); ?>
                                      <input type="hidden" name="action" value="edit">
                                      <input type="hidden" name="id" value="<?php echo $sub['id']; ?>">
                                      <div class="modal-header">
                                        <h5 class="modal-title">Edit Subcategory</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                      </div>
                                      <div class="modal-body text-start">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Subcategory Name</label>
                                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($sub['name']); ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Parent Category</label>
                                                <select name="category_id" class="form-select" required>
                                                    <?php foreach ($activeCategories as $ac): ?>
                                                        <option value="<?php echo $ac['id']; ?>" <?php echo $sub['category_id'] == $ac['id'] ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($ac['name']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Image</label>
                                                <input type="file" name="image" class="form-control" accept="image/*">
                                                <small class="text-muted">Leave empty to keep existing image</small>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Description</label>
                                                <textarea name="description" rows="4" class="form-control"><?php echo htmlspecialchars($sub['description'] ?? ''); ?></textarea>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select">
                                                    <option <?php echo $sub['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                                    <option <?php echo $sub['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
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

                                <!-- DELETE SUBCATEGORY MODAL -->
                                <div class="modal fade" id="deleteSubModal<?php echo $sub['id']; ?>" tabindex="-1" aria-hidden="true">
                                  <div class="modal-dialog modal-dialog-centered">
                                    <form method="post" class="modal-content">
                                      <?php echo csrfTokenInput(); ?>
                                      <input type="hidden" name="action" value="delete">
                                      <input type="hidden" name="id" value="<?php echo $sub['id']; ?>">
                                      <div class="modal-header">
                                        <h5 class="modal-title">Delete Subcategory</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                      </div>
                                      <div class="modal-body text-start">
                                        <p>Are you sure you want to delete the subcategory <strong><?php echo htmlspecialchars($sub['name']); ?></strong>?</p>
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

<!-- ADD SUBCATEGORY MODAL -->
<div class="modal fade" id="addSubCategoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form method="post" enctype="multipart/form-data" class="modal-content">
      <?php echo csrfTokenInput(); ?>
      <input type="hidden" name="action" value="add">
      <div class="modal-header">
        <h5 class="modal-title">Add Subcategory</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Subcategory Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Fresh Fruits" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Parent Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="" disabled selected>Choose parent category...</option>
                    <?php foreach ($activeCategories as $ac): ?>
                        <option value="<?php echo $ac['id']; ?>"><?php echo htmlspecialchars($ac['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" rows="4" class="form-control" placeholder="Subcategory details..."></textarea>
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
        <button type="submit" class="btn btn-admin-primary">Save Subcategory</button>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
