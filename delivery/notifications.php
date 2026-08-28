<?php
$pageTitle = 'Notifications';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
startSession();
requireDeliveryBoyLogin();
include __DIR__ . '/includes/data.php';

$deliveryBoyId = $_SESSION['delivery_boy_id'];

// Handle mark-all-read POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['notif_msg'] = 'Security check failed.';
        $_SESSION['notif_type'] = 'danger';
        header('Location: notifications.php');
        exit;
    }
    if ($_POST['action'] === 'mark_all_read') {
        $pdo->prepare(
            'UPDATE notifications SET is_read = 1 WHERE delivery_boy_id = ?'
        )->execute([$deliveryBoyId]);
        $_SESSION['notif_msg'] = 'All notifications marked as read.';
        $_SESSION['notif_type'] = 'success';
        header('Location: notifications.php');
        exit;
    }
}

$notifications = getNotifications(50);

// Icon map by notification type
function notifIcon($type) {
    $map = [
        'assignment'     => 'bi-bag',
        'order_update'   => 'bi-arrow-repeat',
        'order_delivered'=> 'bi-check-circle',
        'reminder'       => 'bi-exclamation-circle',
        'bonus'          => 'bi-gift',
        'payment'        => 'bi-currency-rupee',
        'system'         => 'bi-bell',
    ];
    return $map[$type] ?? 'bi-bell';
}

include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="card-delivery p-3 p-md-4">
        <div class="card-header">
            <h3>Alerts & updates</h3>
            <form method="post" class="d-inline">
                <?php echo csrfTokenInput(); ?>
                <input type="hidden" name="action" value="mark_all_read">
                <button type="submit" class="btn-delivery-outline btn btn-sm">Mark all read</button>
            </form>
        </div>

        <?php if (isset($_SESSION['notif_msg'])): ?>
            <div class="alert alert-<?php echo htmlspecialchars($_SESSION['notif_type'] ?? 'info'); ?> mb-3">
                <?php echo htmlspecialchars($_SESSION['notif_msg']); unset($_SESSION['notif_msg'], $_SESSION['notif_type']); ?>
            </div>
        <?php endif; ?>

        <div class="notification-list">
            <?php if (empty($notifications)): ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-bell-slash fs-2 d-block mb-2"></i>
                    No notifications yet.
                </div>
            <?php else: ?>
                <?php foreach ($notifications as $note): ?>
                    <div class="notification-item <?php echo $note['is_read'] ? '' : 'unread'; ?>"
                         id="notif-<?php echo (int)$note['id']; ?>">
                        <div class="d-flex gap-3 flex-grow-1">
                            <div class="notification-icon">
                                <i class="bi <?php echo notifIcon($note['type']); ?>"></i>
                            </div>
                            <div>
                                <div class="fw-bold"><?php echo htmlspecialchars($note['title']); ?></div>
                                <div class="text-muted small"><?php echo htmlspecialchars($note['message']); ?></div>
                            </div>
                        </div>
                        <div class="d-flex flex-column align-items-end gap-1">
                            <div class="text-muted small">
                                <?php
                                $diff = time() - strtotime($note['created_at']);
                                if ($diff < 60) echo 'just now';
                                elseif ($diff < 3600) echo (int)($diff/60) . ' min ago';
                                elseif ($diff < 86400) echo (int)($diff/3600) . ' hr ago';
                                else echo date('d M', strtotime($note['created_at']));
                                ?>
                            </div>
                            <?php if (!$note['is_read']): ?>
                                <button class="btn btn-sm btn-link p-0 text-muted mark-read-btn"
                                        data-notif-id="<?php echo (int)$note['id']; ?>"
                                        style="font-size:0.75rem;">Mark read</button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// AJAX: mark single notification as read
document.querySelectorAll('.mark-read-btn').forEach(btn => {
    btn.addEventListener('click', async function() {
        const id = this.dataset.notifId;
        const res = await fetch('api/mark-notification-read.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                notification_id: id,
                csrf_token: '<?php echo htmlspecialchars(generateCSRFToken()); ?>'
            })
        });
        const data = await res.json();
        if (data.success) {
            const item = document.getElementById('notif-' + id);
            if (item) {
                item.classList.remove('unread');
                this.remove();
            }
            // Update badge count
            const badge = document.getElementById('notifBadge');
            if (badge) {
                const count = parseInt(badge.textContent || '0') - 1;
                badge.textContent = count;
                if (count <= 0) badge.classList.add('d-none');
            }
        }
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
