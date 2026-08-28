<?php
$pageTitle = 'Notifications';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Handle POST: Send notification OR mark all as read
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $action = $_POST['action'] ?? '';

        // SEND NOTIFICATION
        if ($action === 'send') {
            $target = sanitizeInput($_POST['target'] ?? 'all'); // 'all', 'user', 'delivery'
            $userId = (int)($_POST['user_id'] ?? 0);
            $deliveryId = (int)($_POST['delivery_boy_id'] ?? 0);
            $title = sanitizeInput($_POST['title'] ?? '');
            $message = sanitizeInput($_POST['message'] ?? '');
            $type = sanitizeInput($_POST['type'] ?? 'general');

            if (empty($title) || empty($message)) {
                $errorMsg = 'Title and message are required.';
            } else {
                if ($target === 'all') {
                    // Broadcast to all customers
                    $users = $pdo->query("SELECT id FROM users WHERE status = 'active'")->fetchAll();
                    foreach ($users as $u) {
                        $stmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$u['id'], $title, $message, $type]);
                    }
                    $successMsg = 'Notification broadcasted to all customers!';
                } elseif ($target === 'user' && $userId > 0) {
                    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$userId, $title, $message, $type]);
                    $successMsg = 'Notification sent to customer!';
                } elseif ($target === 'delivery' && $deliveryId > 0) {
                    $stmt = $pdo->prepare("INSERT INTO notifications (delivery_boy_id, title, message, type) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$deliveryId, $title, $message, $type]);
                    $successMsg = 'Notification sent to rider!';
                } else {
                    $errorMsg = 'Invalid notification target.';
                }
            }
        } elseif ($action === 'mark_all_read') {
            $pdo->exec("UPDATE notifications SET is_read = 1");
            $successMsg = 'All notifications marked as read.';
        }
    }
}

// Fetch recent notifications (all types, admin view)
$stmt = $pdo->query("
    SELECT n.*, 
           u.name AS user_name, 
           db.name AS rider_name
    FROM notifications n
    LEFT JOIN users u ON n.user_id = u.id
    LEFT JOIN delivery_boys db ON n.delivery_boy_id = db.id
    ORDER BY n.created_at DESC LIMIT 100
");
$notifications = $stmt->fetchAll();

// Fetch customers & riders for send form
$customers = $pdo->query("SELECT id, name FROM users WHERE status = 'active' ORDER BY name ASC")->fetchAll();
$riders = $pdo->query("SELECT id, name FROM delivery_boys WHERE status = 'active' ORDER BY name ASC")->fetchAll();

// Unread count
$unreadCount = (int)$pdo->query("SELECT COUNT(*) FROM notifications WHERE is_read = 0")->fetchColumn();
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Notifications Center</h1>
        <p class="page-subtitle">Send and manage platform-wide notifications.</p>
    </div>
    <div class="d-flex gap-2">
        <?php if ($unreadCount > 0): ?>
            <form method="post" class="d-inline">
                <?php echo csrfTokenInput(); ?>
                <input type="hidden" name="action" value="mark_all_read">
                <button type="submit" class="btn btn-admin-outline">Mark All Read (<?php echo $unreadCount; ?>)</button>
            </form>
        <?php endif; ?>
        <button class="btn btn-admin-primary" data-bs-toggle="modal" data-bs-target="#sendNotificationModal">
            <i class="bi bi-bell-fill me-2"></i>Send Notification
        </button>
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

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Title</th>
                    <th>Message</th>
                    <th>Sent To</th>
                    <th>Date & Time</th>
                    <th>Read</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($notifications)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">No notifications found.</td></tr>
                <?php else: ?>
                    <?php foreach ($notifications as $n): ?>
                        <tr class="<?php echo $n['is_read'] ? '' : 'table-warning'; ?>">
                            <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars(ucfirst($n['type'] ?? 'general')); ?></span></td>
                            <td><strong><?php echo htmlspecialchars($n['title']); ?></strong></td>
                            <td class="small"><?php echo htmlspecialchars(substr($n['message'], 0, 100)) . (strlen($n['message']) > 100 ? '...' : ''); ?></td>
                            <td class="small">
                                <?php if ($n['user_name']): ?>
                                    <i class="bi bi-person text-primary"></i> <?php echo htmlspecialchars($n['user_name']); ?>
                                <?php elseif ($n['rider_name']): ?>
                                    <i class="bi bi-bicycle text-success"></i> <?php echo htmlspecialchars($n['rider_name']); ?>
                                <?php else: ?>
                                    <span class="text-muted">Admin</span>
                                <?php endif; ?>
                            </td>
                            <td class="small"><?php echo date('d M Y h:i A', strtotime($n['created_at'])); ?></td>
                            <td>
                                <?php if ($n['is_read']): ?>
                                    <i class="bi bi-check-circle text-success"></i>
                                <?php else: ?>
                                    <i class="bi bi-circle text-muted"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- SEND NOTIFICATION MODAL -->
<div class="modal fade" id="sendNotificationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form method="post" class="modal-content">
      <?php echo csrfTokenInput(); ?>
      <input type="hidden" name="action" value="send">
      <div class="modal-header">
        <h5 class="modal-title">Send Notification</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Notification Title</label>
                <input type="text" name="title" class="form-control" placeholder="e.g. Flash Sale starts now!" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Notification Type</label>
                <select name="type" class="form-select">
                    <option value="general">General</option>
                    <option value="offer">Offer / Promo</option>
                    <option value="order_update">Order Update</option>
                    <option value="assignment">Assignment</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Message Body</label>
                <textarea name="message" class="form-control" rows="4" placeholder="Enter notification message..." required></textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Send To</label>
                <select name="target" id="targetSelect" class="form-select" onchange="toggleTargetInputs()">
                    <option value="all">All Customers (Broadcast)</option>
                    <option value="user">Specific Customer</option>
                    <option value="delivery">Specific Delivery Rider</option>
                </select>
            </div>
            <div class="col-12 d-none" id="userSelect">
                <label class="form-label">Select Customer</label>
                <select name="user_id" class="form-select">
                    <option value="" disabled selected>Choose customer...</option>
                    <?php foreach ($customers as $cu): ?>
                        <option value="<?php echo $cu['id']; ?>"><?php echo htmlspecialchars($cu['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 d-none" id="riderSelect">
                <label class="form-label">Select Rider</label>
                <select name="delivery_boy_id" class="form-select">
                    <option value="" disabled selected>Choose rider...</option>
                    <?php foreach ($riders as $r): ?>
                        <option value="<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-admin-primary"><i class="bi bi-send me-2"></i>Send</button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleTargetInputs() {
    const target = document.getElementById('targetSelect').value;
    document.getElementById('userSelect').classList.add('d-none');
    document.getElementById('riderSelect').classList.add('d-none');

    if (target === 'user') {
        document.getElementById('userSelect').classList.remove('d-none');
    } else if (target === 'delivery') {
        document.getElementById('riderSelect').classList.remove('d-none');
    }
}
</script>

<?php include 'includes/admin-footer.php'; ?>
