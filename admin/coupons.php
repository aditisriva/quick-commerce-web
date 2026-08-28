<?php
$pageTitle = 'Coupons';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Handle POST actions for Coupon CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $action = $_POST['action'] ?? '';

        // CREATE COUPON
        if ($action === 'add') {
            $code = strtoupper(sanitizeInput($_POST['code'] ?? ''));
            $description = sanitizeInput($_POST['description'] ?? '');
            $discountType = sanitizeInput($_POST['discount_type'] ?? 'percentage') === 'fixed' ? 'fixed' : 'percentage';
            $discountValue = (float)($_POST['discount_value'] ?? 0);
            $minimumOrder = (float)($_POST['minimum_order'] ?? 0);
            $maximumDiscount = (float)($_POST['maximum_discount'] ?? 0);
            $usageLimit = (int)($_POST['usage_limit'] ?? 0);
            $perUserLimit = (int)($_POST['per_user_limit'] ?? 1);
            $startDate = sanitizeInput($_POST['start_date'] ?? date('Y-m-d H:i:s'));
            $expiryDate = sanitizeInput($_POST['expiry_date'] ?? date('Y-m-d H:i:s'));
            $status = sanitizeInput($_POST['status'] ?? 'active') === 'Active' ? 'active' : 'inactive';

            if (empty($code) || $discountValue <= 0) {
                $errorMsg = 'Coupon code and a valid discount value are required.';
            } else {
                $chk = $pdo->prepare("SELECT id FROM coupons WHERE code = ? LIMIT 1");
                $chk->execute([$code]);
                if ($chk->fetch()) {
                    $errorMsg = 'Coupon code already exists.';
                } else {
                    $stmt = $pdo->prepare("
                        INSERT INTO coupons (code, description, discount_type, discount_value, minimum_order, maximum_discount, usage_limit, per_user_limit, start_date, expiry_date, status)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$code, $description, $discountType, $discountValue, $minimumOrder, $maximumDiscount, $usageLimit, $perUserLimit, $startDate, $expiryDate, $status]);
                    $successMsg = 'Coupon created successfully!';
                }
            }
        }

        // EDIT COUPON
        elseif ($action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $code = strtoupper(sanitizeInput($_POST['code'] ?? ''));
            $description = sanitizeInput($_POST['description'] ?? '');
            $discountType = sanitizeInput($_POST['discount_type'] ?? 'percentage') === 'fixed' ? 'fixed' : 'percentage';
            $discountValue = (float)($_POST['discount_value'] ?? 0);
            $minimumOrder = (float)($_POST['minimum_order'] ?? 0);
            $maximumDiscount = (float)($_POST['maximum_discount'] ?? 0);
            $usageLimit = (int)($_POST['usage_limit'] ?? 0);
            $perUserLimit = (int)($_POST['per_user_limit'] ?? 1);
            $startDate = sanitizeInput($_POST['start_date'] ?? date('Y-m-d H:i:s'));
            $expiryDate = sanitizeInput($_POST['expiry_date'] ?? date('Y-m-d H:i:s'));
            $status = sanitizeInput($_POST['status'] ?? 'active') === 'Active' ? 'active' : 'inactive';

            if (!$id || empty($code) || $discountValue <= 0) {
                $errorMsg = 'Invalid details provided.';
            } else {
                $chk = $pdo->prepare("SELECT id FROM coupons WHERE code = ? AND id != ? LIMIT 1");
                $chk->execute([$code, $id]);
                if ($chk->fetch()) {
                    $errorMsg = 'Another coupon with this code already exists.';
                } else {
                    $stmt = $pdo->prepare("
                        UPDATE coupons 
                        SET code = ?, description = ?, discount_type = ?, discount_value = ?, 
                            minimum_order = ?, maximum_discount = ?, usage_limit = ?, 
                            per_user_limit = ?, start_date = ?, expiry_date = ?, status = ?, updated_at = NOW()
                        WHERE id = ?
                    ");
                    $stmt->execute([$code, $description, $discountType, $discountValue, $minimumOrder, $maximumDiscount, $usageLimit, $perUserLimit, $startDate, $expiryDate, $status, $id]);
                    $successMsg = 'Coupon updated successfully!';
                }
            }
        }

        // DELETE COUPON
        elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare("DELETE FROM coupons WHERE id = ?");
                $stmt->execute([$id]);
                $successMsg = 'Coupon deleted successfully!';
            }
        }
    }
}

// Fetch coupons listing with usage count
$stmt = $pdo->query("
    SELECT c.*, 
           (SELECT COUNT(*) FROM coupon_usage cu WHERE cu.coupon_id = c.id) AS usage_count 
    FROM coupons c 
    ORDER BY c.created_at DESC
");
$coupons = $stmt->fetchAll();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Coupons & Offers</h1>
        <p class="page-subtitle">Create and manage promotional campaigns for customer acquisition.</p>
    </div>
    <button class="btn btn-admin-primary" data-bs-toggle="modal" data-bs-target="#createCouponModal">
        <i class="bi bi-plus-lg me-2"></i>Create Coupon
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

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Coupon Code</th>
                    <th>Type</th>
                    <th>Value</th>
                    <th>Min Order</th>
                    <th>Max Discount</th>
                    <th>Used</th>
                    <th>Status</th>
                    <th>Expiry</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($coupons)): ?>
                    <tr><td colspan="9" class="text-center py-4 text-muted">No coupons configured yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($coupons as $c): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($c['code']); ?></strong></td>
                            <td><?php echo ucfirst($c['discount_type']); ?></td>
                            <td><?php echo $c['discount_type'] === 'percentage' ? $c['discount_value'] . '%' : '₹' . number_format($c['discount_value'], 2); ?></td>
                            <td>₹<?php echo number_format($c['minimum_order'], 2); ?></td>
                            <td>₹<?php echo number_format($c['maximum_discount'] ?: 0, 2); ?></td>
                            <td><?php echo (int)$c['usage_count']; ?> / <?php echo $c['usage_limit'] ?: '∞'; ?></td>
                            <td>
                                <?php
                                $statusClass = 'badge-success';
                                if ($c['status'] === 'inactive') $statusClass = 'badge-secondary';
                                elseif (strtotime($c['expiry_date']) < time()) {
                                    $statusClass = 'badge-danger';
                                    $c['status'] = 'expired';
                                }
                                ?>
                                <span class="badge-status <?php echo $statusClass; ?>"><?php echo ucfirst($c['status']); ?></span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($c['expiry_date'])); ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button class="icon-btn" title="Edit" data-bs-toggle="modal" data-bs-target="#editCouponModal<?php echo $c['id']; ?>"><i class="bi bi-pencil"></i></button>
                                    <button class="icon-btn text-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteCouponModal<?php echo $c['id']; ?>"><i class="bi bi-trash"></i></button>
                                </div>

                                <!-- EDIT MODAL -->
                                <div class="modal fade" id="editCouponModal<?php echo $c['id']; ?>" tabindex="-1" aria-hidden="true">
                                  <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <form method="post" class="modal-content">
                                      <?php echo csrfTokenInput(); ?>
                                      <input type="hidden" name="action" value="edit">
                                      <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                                      <div class="modal-header">
                                        <h5 class="modal-title">Edit Coupon</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                      </div>
                                      <div class="modal-body text-start">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Coupon Code</label>
                                                <input type="text" name="code" class="form-control" value="<?php echo htmlspecialchars($c['code']); ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Discount Type</label>
                                                <select name="discount_type" class="form-select">
                                                    <option value="percentage" <?php echo $c['discount_type'] === 'percentage' ? 'selected' : ''; ?>>Percentage (%)</option>
                                                    <option value="fixed" <?php echo $c['discount_type'] === 'fixed' ? 'selected' : ''; ?>>Fixed Amount (₹)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Discount Value</label>
                                                <input type="number" step="0.01" name="discount_value" class="form-control" value="<?php echo $c['discount_value']; ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Minimum Order Requirement (₹)</label>
                                                <input type="number" step="0.01" name="minimum_order" class="form-control" value="<?php echo $c['minimum_order']; ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Maximum Discount Cap (₹)</label>
                                                <input type="number" step="0.01" name="maximum_discount" class="form-control" value="<?php echo $c['maximum_discount']; ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Total Usage Limit</label>
                                                <input type="number" name="usage_limit" class="form-control" value="<?php echo $c['usage_limit']; ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Per Customer Limit</label>
                                                <input type="number" name="per_user_limit" class="form-control" value="<?php echo $c['per_user_limit']; ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select">
                                                    <option <?php echo $c['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                                    <option <?php echo $c['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Start Date</label>
                                                <input type="datetime-local" name="start_date" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($c['start_date'])); ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Expiry Date</label>
                                                <input type="datetime-local" name="expiry_date" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($c['expiry_date'])); ?>" required>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Description</label>
                                                <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($c['description'] ?? ''); ?></textarea>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                                        <submit class="btn btn-admin-primary" type="submit">Save Changes</submit>
                                      </div>
                                    </form>
                                  </div>
                                </div>

                                <!-- DELETE MODAL -->
                                <div class="modal fade" id="deleteCouponModal<?php echo $c['id']; ?>" tabindex="-1" aria-hidden="true">
                                  <div class="modal-dialog modal-dialog-centered">
                                    <form method="post" class="modal-content">
                                      <?php echo csrfTokenInput(); ?>
                                      <input type="hidden" name="action" value="delete">
                                      <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                                      <div class="modal-header">
                                        <h5 class="modal-title">Delete Coupon</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                      </div>
                                      <div class="modal-body text-start">
                                        <p>Are you sure you want to delete coupon <strong><?php echo htmlspecialchars($c['code']); ?></strong>?</p>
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

<!-- CREATE MODAL -->
<div class="modal fade" id="createCouponModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form method="post" class="modal-content">
      <?php echo csrfTokenInput(); ?>
      <input type="hidden" name="action" value="add">
      <div class="modal-header">
        <h5 class="modal-title">Create Coupon</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Coupon Code</label>
                <input type="text" name="code" class="form-control" placeholder="e.g. MEGA50" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Discount Type</label>
                <select name="discount_type" class="form-select">
                    <option value="percentage">Percentage (%)</option>
                    <option value="fixed">Fixed Amount (₹)</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Discount Value</label>
                <input type="number" step="0.01" name="discount_value" class="form-control" placeholder="e.g. 10 or 50" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Minimum Order Requirement (₹)</label>
                <input type="number" step="0.01" name="minimum_order" class="form-control" value="0">
            </div>
            <div class="col-md-6">
                <label class="form-label">Maximum Discount Cap (₹)</label>
                <input type="number" step="0.01" name="maximum_discount" class="form-control" value="0">
            </div>
            <div class="col-md-6">
                <label class="form-label">Total Usage Limit</label>
                <input type="number" name="usage_limit" class="form-control" placeholder="Leave empty for unlimited">
            </div>
            <div class="col-md-6">
                <label class="form-label">Per Customer Limit</label>
                <input type="number" name="per_user_limit" class="form-control" value="1">
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Start Date</label>
                <input type="datetime-local" name="start_date" class="form-control" value="<?php echo date('Y-m-d\T00:00'); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Expiry Date</label>
                <input type="datetime-local" name="expiry_date" class="form-control" value="<?php echo date('Y-m-d\T23:59', strtotime('+30 days')); ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Brief coupon description for customers..."></textarea>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-admin-primary">Create Coupon</button>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
