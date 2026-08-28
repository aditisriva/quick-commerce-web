<?php
$pageTitle = 'Delivery Boys';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Handle POST actions (Add Rider, Toggle Status)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'add') {
            $name = sanitizeInput($_POST['name'] ?? '');
            $email = sanitizeInput($_POST['email'] ?? '');
            $phone = sanitizeInput($_POST['phone'] ?? '');
            $employeeId = sanitizeInput($_POST['employee_id'] ?? '');
            $vehicleType = sanitizeInput($_POST['vehicle_type'] ?? '');
            $vehicleNumber = sanitizeInput($_POST['vehicle_number'] ?? '');
            $licenseNumber = sanitizeInput($_POST['license_number'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($name) || empty($email) || empty($phone) || empty($employeeId) || empty($password)) {
                $errorMsg = 'Name, Email, Phone, Employee ID, and Password are required.';
            } else {
                // Check if email, phone, or employee_id is already taken
                $chk = $pdo->prepare("SELECT id FROM delivery_boys WHERE email = ? OR phone = ? OR employee_id = ? LIMIT 1");
                $chk->execute([$email, $phone, $employeeId]);
                if ($chk->fetch()) {
                    $errorMsg = 'Email, Phone number, or Employee ID is already registered.';
                } else {
                    $hashedPassword = hashPassword($password);
                    $stmt = $pdo->prepare("
                        INSERT INTO delivery_boys (name, email, phone, password, employee_id, vehicle_type, vehicle_number, license_number, status, availability)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active', 'offline')
                    ");
                    $stmt->execute([$name, $email, $phone, $hashedPassword, $employeeId, $vehicleType, $vehicleNumber, $licenseNumber]);
                    $successMsg = 'Delivery rider added successfully!';
                }
            }
        } elseif ($action === 'toggle_status') {
            $id = (int)($_POST['id'] ?? 0);
            $status = sanitizeInput($_POST['status'] ?? 'active') === 'active' ? 'active' : 'inactive';
            if ($id > 0) {
                $stmt = $pdo->prepare("UPDATE delivery_boys SET status = ? WHERE id = ?");
                $stmt->execute([$status, $id]);
                $successMsg = 'Rider status updated successfully!';
            }
        }
    }
}

// Fetch delivery boys from DB
$stmt = $pdo->query(
    'SELECT db.*, 
            (SELECT COUNT(*) FROM orders o WHERE o.delivery_boy_id = db.id AND o.order_status NOT IN (\'delivered\',\'cancelled\')) AS assigned_orders_count
     FROM delivery_boys db
     ORDER BY db.created_at DESC'
);
$deliveryBoys = $stmt->fetchAll();

$totalRiders  = count($deliveryBoys);
$onDutyCount  = 0;
foreach ($deliveryBoys as $db) {
    if ($db['availability'] === 'online' || $db['availability'] === 'busy') {
        $onDutyCount++;
    }
}
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Delivery Boys</h1>
        <p class="page-subtitle">Manage riders, routes, and dispatch performance.</p>
    </div>
    <button class="btn btn-admin-primary" data-bs-toggle="modal" data-bs-target="#addRiderModal">
        <i class="bi bi-plus-lg me-2"></i>Add Rider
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

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Active Riders</div><h3 class="stat-value"><?php echo $totalRiders; ?></h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">On Duty</div><h3 class="stat-value"><?php echo $onDutyCount; ?></h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Avg. Delivery</div><h3 class="stat-value">18 min</h3></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-label">Ratings</div><h3 class="stat-value">4.8/5</h3></div></div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Name</th><th>Employee ID</th><th>Phone</th><th>Assigned Orders</th><th>Vehicle</th><th>Availability</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php if (empty($deliveryBoys)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No delivery boys found in database.</td></tr>
                <?php else: ?>
                    <?php foreach ($deliveryBoys as $db): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($db['name']); ?></strong></td>
                            <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars($db['employee_id']); ?></span></td>
                            <td><?php echo htmlspecialchars($db['phone']); ?></td>
                            <td><strong><?php echo (int)$db['assigned_orders_count']; ?></strong></td>
                            <td><?php echo htmlspecialchars($db['vehicle_type'] ?? 'N/A'); ?> (<?php echo htmlspecialchars($db['vehicle_number'] ?? ''); ?>)</td>
                            <td>
                                <?php if ($db['availability'] === 'online'): ?>
                                    <span class="badge-status badge-success">Online</span>
                                <?php elseif ($db['availability'] === 'busy'): ?>
                                    <span class="badge-status badge-warning">Busy</span>
                                <?php else: ?>
                                    <span class="badge-status badge-secondary">Offline</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="post" class="d-inline">
                                    <?php echo csrfTokenInput(); ?>
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="id" value="<?php echo $db['id']; ?>">
                                    <input type="hidden" name="status" value="<?php echo $db['status'] === 'active' ? 'inactive' : 'active'; ?>">
                                    <button type="submit" class="border-0 bg-transparent p-0">
                                        <span class="badge bg-<?php echo $db['status'] === 'active' ? 'success' : 'secondary'; ?>" style="cursor: pointer;">
                                            <?php echo ucfirst($db['status']); ?>
                                        </span>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <a href="delivery-boy-details.php?id=<?php echo (int)$db['id']; ?>" class="btn btn-admin-outline btn-sm">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ADD RIDER MODAL -->
<div class="modal fade" id="addRiderModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form method="post" class="modal-content">
      <?php echo csrfTokenInput(); ?>
      <input type="hidden" name="action" value="add">
      <div class="modal-header">
        <h5 class="modal-title">Add Delivery Rider</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Employee ID</label>
                <input type="text" name="employee_id" class="form-control" placeholder="e.g. EMP102" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Vehicle Type</label>
                <input type="text" name="vehicle_type" class="form-control" placeholder="e.g. Bike, Cycle, Scooter">
            </div>
            <div class="col-md-6">
                <label class="form-label">Vehicle Number</label>
                <input type="text" name="vehicle_number" class="form-control" placeholder="e.g. DL-01-AB-1234">
            </div>
            <div class="col-md-6">
                <label class="form-label">Driving License Number</label>
                <input type="text" name="license_number" class="form-control">
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-admin-primary">Save Rider</button>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
