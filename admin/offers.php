<?php
$pageTitle = 'Offers';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Handle POST actions for Offers CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $action = $_POST['action'] ?? '';

        // CREATE OFFER
        if ($action === 'add') {
            $title = sanitizeInput($_POST['title'] ?? '');
            $description = sanitizeInput($_POST['description'] ?? '');
            $discount = (float)($_POST['discount'] ?? 0);
            $startDate = sanitizeInput($_POST['start_date'] ?? date('Y-m-d H:i:s'));
            $endDate = sanitizeInput($_POST['end_date'] ?? date('Y-m-d H:i:s'));
            $status = sanitizeInput($_POST['status'] ?? 'active') === 'Active' ? 'active' : 'inactive';

            if (empty($title)) {
                $errorMsg = 'Offer title is required.';
            } else {
                $imageName = null;

                // Handle Image Upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        $imageName = 'offer_' . time() . '.' . $ext;
                        $target = __DIR__ . '/../assets/uploads/offers/';
                        if (!is_dir($target)) mkdir($target, 0755, true);
                        move_uploaded_file($_FILES['image']['tmp_name'], $target . $imageName);
                    }
                }

                $stmt = $pdo->prepare("
                    INSERT INTO offers (title, description, image, discount, start_date, end_date, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$title, $description, $imageName, $discount, $startDate, $endDate, $status]);
                $successMsg = 'Offer created successfully!';
            }
        }

        // EDIT OFFER
        elseif ($action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $title = sanitizeInput($_POST['title'] ?? '');
            $description = sanitizeInput($_POST['description'] ?? '');
            $discount = (float)($_POST['discount'] ?? 0);
            $startDate = sanitizeInput($_POST['start_date'] ?? date('Y-m-d H:i:s'));
            $endDate = sanitizeInput($_POST['end_date'] ?? date('Y-m-d H:i:s'));
            $status = sanitizeInput($_POST['status'] ?? 'active') === 'Active' ? 'active' : 'inactive';

            if (!$id || empty($title)) {
                $errorMsg = 'Invalid details provided.';
            } else {
                // Fetch existing image
                $stmt = $pdo->prepare("SELECT image FROM offers WHERE id = ?");
                $stmt->execute([$id]);
                $imageName = $stmt->fetchColumn() ?: null;

                // Handle Image Upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        // Delete old image
                        if ($imageName && file_exists(__DIR__ . '/../assets/uploads/offers/' . $imageName)) {
                            @unlink(__DIR__ . '/../assets/uploads/offers/' . $imageName);
                        }
                        $imageName = 'offer_' . time() . '.' . $ext;
                        $target = __DIR__ . '/../assets/uploads/offers/';
                        if (!is_dir($target)) mkdir($target, 0755, true);
                        move_uploaded_file($_FILES['image']['tmp_name'], $target . $imageName);
                    }
                }

                $stmt = $pdo->prepare("
                    UPDATE offers 
                    SET title = ?, description = ?, image = ?, discount = ?, start_date = ?, end_date = ?, status = ?, updated_at = NOW()
                    WHERE id = ?
                ");
                $stmt->execute([$title, $description, $imageName, $discount, $startDate, $endDate, $status, $id]);
                $successMsg = 'Offer updated successfully!';
            }
        }

        // DELETE OFFER
        elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                // Delete image file
                $stmt = $pdo->prepare("SELECT image FROM offers WHERE id = ?");
                $stmt->execute([$id]);
                $imageName = $stmt->fetchColumn();
                if ($imageName && file_exists(__DIR__ . '/../assets/uploads/offers/' . $imageName)) {
                    @unlink(__DIR__ . '/../assets/uploads/offers/' . $imageName);
                }

                $stmt = $pdo->prepare("DELETE FROM offers WHERE id = ?");
                $stmt->execute([$id]);
                $successMsg = 'Offer deleted successfully!';
            }
        }
    }
}

// Fetch offers list
$stmt = $pdo->query("SELECT * FROM offers ORDER BY created_at DESC");
$offers = $stmt->fetchAll();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Offers</h1>
        <p class="page-subtitle">Highlight store deals and seasonal campaigns.</p>
    </div>
    <button class="btn btn-admin-primary" data-bs-toggle="modal" data-bs-target="#addOfferModal">
        <i class="bi bi-plus-lg me-2"></i>Add Offer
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

<div class="row g-3">
    <?php if (empty($offers)): ?>
        <div class="col-12 text-center py-5 text-muted">No promotional offers active.</div>
    <?php else: ?>
        <?php foreach ($offers as $off): 
            $img = !empty($off['image']) ? '../assets/uploads/offers/' . htmlspecialchars($off['image']) : 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=400&q=80';
            
            // Check expiry date
            $isExpired = strtotime($off['end_date']) < time();
            $cardClass = $isExpired ? 'bg-light text-muted' : '';
        ?>
            <div class="col-md-6 col-xl-4">
                <div class="promo-card <?php echo $cardClass; ?>" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.85)), url('<?php echo $img; ?>'); background-size: cover; background-position: center; border-radius: 16px; padding: 2rem; color: #fff; min-height: 220px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div class="promo-badge" style="background: var(--admin-primary); display: inline-block; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; margin-bottom: 0.8rem;">
                            <?php echo (float)$off['discount'] > 0 ? (float)$off['discount'] . '% OFF' : 'DEAL'; ?>
                        </div>
                        <h4 class="fw-bold"><?php echo htmlspecialchars($off['title']); ?></h4>
                        <p class="small text-white-50 mb-0"><?php echo htmlspecialchars($off['description']); ?></p>
                        <small class="d-block text-white-50 mt-1" style="font-size:0.75rem;">Ends: <?php echo date('d M Y', strtotime($off['end_date'])); ?></small>
                    </div>
                    <div class="d-flex gap-2 justify-content-end mt-3">
                        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#editOfferModal<?php echo $off['id']; ?>">Edit</button>
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteOfferModal<?php echo $off['id']; ?>">Delete</button>
                    </div>
                </div>
            </div>

            <!-- EDIT MODAL -->
            <div class="modal fade text-dark" id="editOfferModal<?php echo $off['id']; ?>" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-lg modal-dialog-centered">
                <form method="post" enctype="multipart/form-data" class="modal-content">
                  <?php echo csrfTokenInput(); ?>
                  <input type="hidden" name="action" value="edit">
                  <input type="hidden" name="id" value="<?php echo $off['id']; ?>">
                  <div class="modal-header">
                    <h5 class="modal-title text-dark">Edit Offer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-dark">Offer Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($off['title']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-dark">Discount (%)</label>
                            <input type="number" step="0.01" name="discount" class="form-control" value="<?php echo $off['discount']; ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-dark">Offer Poster Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-dark">Start Date</label>
                            <input type="datetime-local" name="start_date" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($off['start_date'])); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-dark">End Date</label>
                            <input type="datetime-local" name="end_date" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($off['end_date'])); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-dark">Description</label>
                            <textarea name="description" rows="3" class="form-control"><?php echo htmlspecialchars($off['description'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-dark">Status</label>
                            <select name="status" class="form-select">
                                <option <?php echo $off['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option <?php echo $off['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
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
            <div class="modal fade text-dark" id="deleteOfferModal<?php echo $off['id']; ?>" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <form method="post" class="modal-content">
                  <?php echo csrfTokenInput(); ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?php echo $off['id']; ?>">
                  <div class="modal-header">
                    <h5 class="modal-title">Delete Offer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <p>Are you sure you want to delete offer <strong><?php echo htmlspecialchars($off['title']); ?></strong>?</p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                  </div>
                </form>
              </div>
            </div>

        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- ADD OFFER MODAL -->
<div class="modal fade text-dark" id="addOfferModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form method="post" enctype="multipart/form-data" class="modal-content">
      <?php echo csrfTokenInput(); ?>
      <input type="hidden" name="action" value="add">
      <div class="modal-header">
        <h5 class="modal-title">Add Offer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Offer Title</label>
                <input type="text" name="title" class="form-control" placeholder="e.g. Flash Sale" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Discount (%)</label>
                <input type="number" step="0.01" name="discount" class="form-control" placeholder="e.g. 10.00">
            </div>
            <div class="col-12">
                <label class="form-label">Offer Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label">Start Date</label>
                <input type="datetime-local" name="start_date" class="form-control" value="<?php echo date('Y-m-d\T00:00'); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">End Date</label>
                <input type="datetime-local" name="end_date" class="form-control" value="<?php echo date('Y-m-d\T23:59', strtotime('+7 days')); ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" rows="3" class="form-control" placeholder="Brief description..."></textarea>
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
        <button type="submit" class="btn btn-admin-primary">Create Offer</button>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
