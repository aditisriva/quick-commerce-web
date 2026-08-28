<?php
$pageTitle = 'Banners';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Handle POST actions for Banners CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $action = $_POST['action'] ?? '';

        // CREATE BANNER
        if ($action === 'add') {
            $title = sanitizeInput($_POST['title'] ?? '');
            $subtitle = sanitizeInput($_POST['subtitle'] ?? '');
            $ctaText = sanitizeInput($_POST['cta_text'] ?? '');
            $ctaLink = sanitizeInput($_POST['cta_link'] ?? '');
            $displayOrder = (int)($_POST['display_order'] ?? 0);
            $startDate = sanitizeInput($_POST['start_date'] ?? date('Y-m-d H:i:s'));
            $endDate = sanitizeInput($_POST['end_date'] ?? date('Y-m-d H:i:s'));
            $status = sanitizeInput($_POST['status'] ?? 'active') === 'Active' ? 'active' : 'inactive';

            $imageName = null;

            // Handle Image Upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $imageName = 'banner_' . time() . '.' . $ext;
                    $target = __DIR__ . '/../assets/uploads/banners/';
                    if (!is_dir($target)) mkdir($target, 0755, true);
                    move_uploaded_file($_FILES['image']['tmp_name'], $target . $imageName);
                }
            }

            if (empty($imageName)) {
                $errorMsg = 'Banner image is required.';
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO banners (title, subtitle, image, cta_text, cta_link, display_order, start_date, end_date, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$title, $subtitle, $imageName, $ctaText, $ctaLink, $displayOrder, $startDate, $endDate, $status]);
                $successMsg = 'Banner created successfully!';
            }
        }

        // EDIT BANNER
        elseif ($action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $title = sanitizeInput($_POST['title'] ?? '');
            $subtitle = sanitizeInput($_POST['subtitle'] ?? '');
            $ctaText = sanitizeInput($_POST['cta_text'] ?? '');
            $ctaLink = sanitizeInput($_POST['cta_link'] ?? '');
            $displayOrder = (int)($_POST['display_order'] ?? 0);
            $startDate = sanitizeInput($_POST['start_date'] ?? date('Y-m-d H:i:s'));
            $endDate = sanitizeInput($_POST['end_date'] ?? date('Y-m-d H:i:s'));
            $status = sanitizeInput($_POST['status'] ?? 'active') === 'Active' ? 'active' : 'inactive';

            if (!$id) {
                $errorMsg = 'Invalid details provided.';
            } else {
                // Fetch existing image
                $stmt = $pdo->prepare("SELECT image FROM banners WHERE id = ?");
                $stmt->execute([$id]);
                $imageName = $stmt->fetchColumn() ?: null;

                // Handle Image Replacement
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        // Delete old image
                        if ($imageName && file_exists(__DIR__ . '/../assets/uploads/banners/' . $imageName)) {
                            @unlink(__DIR__ . '/../assets/uploads/banners/' . $imageName);
                        }
                        $imageName = 'banner_' . time() . '.' . $ext;
                        $target = __DIR__ . '/../assets/uploads/banners/';
                        if (!is_dir($target)) mkdir($target, 0755, true);
                        move_uploaded_file($_FILES['image']['tmp_name'], $target . $imageName);
                    }
                }

                $stmt = $pdo->prepare("
                    UPDATE banners 
                    SET title = ?, subtitle = ?, image = ?, cta_text = ?, cta_link = ?, 
                        display_order = ?, start_date = ?, end_date = ?, status = ?, updated_at = NOW()
                    WHERE id = ?
                ");
                $stmt->execute([$title, $subtitle, $imageName, $ctaText, $ctaLink, $displayOrder, $startDate, $endDate, $status, $id]);
                $successMsg = 'Banner updated successfully!';
            }
        }

        // DELETE BANNER
        elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                // Delete image file
                $stmt = $pdo->prepare("SELECT image FROM banners WHERE id = ?");
                $stmt->execute([$id]);
                $imageName = $stmt->fetchColumn();
                if ($imageName && file_exists(__DIR__ . '/../assets/uploads/banners/' . $imageName)) {
                    @unlink(__DIR__ . '/../assets/uploads/banners/' . $imageName);
                }

                $stmt = $pdo->prepare("DELETE FROM banners WHERE id = ?");
                $stmt->execute([$id]);
                $successMsg = 'Banner deleted successfully!';
            }
        }
    }
}

// Fetch banners list
$stmt = $pdo->query("SELECT * FROM banners ORDER BY display_order ASC, created_at DESC");
$banners = $stmt->fetchAll();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Banners</h1>
        <p class="page-subtitle">Manage homepage hero and promotional banners.</p>
    </div>
    <button class="btn btn-admin-primary" data-bs-toggle="modal" data-bs-target="#addBannerModal">
        <i class="bi bi-plus-lg me-2"></i>Add Banner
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
    <?php if (empty($banners)): ?>
        <div class="col-12 text-center py-5 text-muted">No homepage banners active.</div>
    <?php else: ?>
        <?php foreach ($banners as $ban): 
            $img = !empty($ban['image']) ? '../assets/uploads/banners/' . htmlspecialchars($ban['image']) : 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=400&q=80';
            $isExpired = strtotime($ban['end_date']) < time();
            $cardClass = $isExpired ? 'opacity-50' : '';
        ?>
            <div class="col-lg-6">
                <div class="banner-card <?php echo $cardClass; ?>" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.85)), url('<?php echo $img; ?>'); background-size: cover; background-position: center; border-radius: 16px; min-height: 250px; display: flex; flex-direction: column; justify-content: space-between; padding: 2rem; color:#fff;">
                    <div class="banner-content">
                        <span class="banner-tag" style="background: rgba(255,255,255,0.2); padding: 0.2rem 0.6rem; border-radius: 12px; font-size: 0.75rem;"><?php echo htmlspecialchars($ban['cta_text'] ?: 'Click Here'); ?></span>
                        <h3 class="fw-bold mt-2"><?php echo htmlspecialchars($ban['title']); ?></h3>
                        <p class="text-white-50 small"><?php echo htmlspecialchars($ban['subtitle']); ?></p>
                        <small class="text-white-50" style="font-size:0.75rem;">Display Order: <strong><?php echo $ban['display_order']; ?></strong> | Status: <strong><?php echo ucfirst($ban['status']); ?></strong></small>
                    </div>
                    <div class="d-flex gap-2 justify-content-end mt-3">
                        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#editBannerModal<?php echo $ban['id']; ?>">Edit</button>
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteBannerModal<?php echo $ban['id']; ?>">Delete</button>
                    </div>
                </div>
            </div>

            <!-- EDIT MODAL -->
            <div class="modal fade text-dark" id="editBannerModal<?php echo $ban['id']; ?>" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-lg modal-dialog-centered">
                <form method="post" enctype="multipart/form-data" class="modal-content">
                  <?php echo csrfTokenInput(); ?>
                  <input type="hidden" name="action" value="edit">
                  <input type="hidden" name="id" value="<?php echo $ban['id']; ?>">
                  <div class="modal-header">
                    <h5 class="modal-title">Edit Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body text-start">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Banner Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($ban['title']); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="subtitle" class="form-control" value="<?php echo htmlspecialchars($ban['subtitle']); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">CTA Button Text</label>
                            <input type="text" name="cta_text" class="form-control" value="<?php echo htmlspecialchars($ban['cta_text']); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">CTA Link URL</label>
                            <input type="text" name="cta_link" class="form-control" value="<?php echo htmlspecialchars($ban['cta_link']); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Display Order</label>
                            <input type="number" name="display_order" class="form-control" value="<?php echo $ban['display_order']; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option <?php echo $ban['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option <?php echo $ban['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Banner Background Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">Leave empty to keep existing image</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Start Date</label>
                            <input type="datetime-local" name="start_date" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($ban['start_date'])); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">End Date</label>
                            <input type="datetime-local" name="end_date" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($ban['end_date'])); ?>" required>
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
            <div class="modal fade text-dark" id="deleteBannerModal<?php echo $ban['id']; ?>" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <form method="post" class="modal-content">
                  <?php echo csrfTokenInput(); ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?php echo $ban['id']; ?>">
                  <div class="modal-header">
                    <h5 class="modal-title">Delete Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body text-start">
                    <p>Are you sure you want to delete banner <strong><?php echo htmlspecialchars($ban['title']); ?></strong>?</p>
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

<!-- ADD BANNER MODAL -->
<div class="modal fade text-dark" id="addBannerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form method="post" enctype="multipart/form-data" class="modal-content">
      <?php echo csrfTokenInput(); ?>
      <input type="hidden" name="action" value="add">
      <div class="modal-header">
        <h5 class="modal-title">Add Banner</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Banner Title</label>
                <input type="text" name="title" class="form-control" placeholder="e.g. Fresh Veggies">
            </div>
            <div class="col-md-6">
                <label class="form-label">Subtitle / Description</label>
                <input type="text" name="subtitle" class="form-control" placeholder="e.g. Save up to 30% today">
            </div>
            <div class="col-md-6">
                <label class="form-label">CTA Button Text</label>
                <input type="text" name="cta_text" class="form-control" placeholder="e.g. Shop Now" value="Shop Now">
            </div>
            <div class="col-md-6">
                <label class="form-label">CTA Link URL</label>
                <input type="text" name="cta_link" class="form-control" placeholder="e.g. /category/fruits-vegetables" value="#">
            </div>
            <div class="col-md-6">
                <label class="form-label">Display Order</label>
                <input type="number" name="display_order" class="form-control" value="0">
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Banner Image</label>
                <input type="file" name="image" class="form-control" accept="image/*" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Start Date</label>
                <input type="datetime-local" name="start_date" class="form-control" value="<?php echo date('Y-m-d\T00:00'); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">End Date</label>
                <input type="datetime-local" name="end_date" class="form-control" value="<?php echo date('Y-m-d\T23:59', strtotime('+15 days')); ?>" required>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-admin-primary">Create Banner</button>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
