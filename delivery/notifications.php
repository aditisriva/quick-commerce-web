<?php
$pageTitle = 'Notifications';
include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="card-delivery p-3 p-md-4">
        <div class="card-header">
            <h3>Alerts & updates</h3>
            <button class="btn-delivery-outline btn btn-sm">Mark all read</button>
        </div>

        <div class="notification-list">
            <?php foreach ($notifications as $note): ?>
                <div class="notification-item <?php echo $note['read'] ? '' : 'unread'; ?>">
                    <div class="d-flex gap-3 flex-grow-1">
                        <div class="notification-icon"><i class="bi bi-<?php echo $note['type'] === 'new-order' ? 'bag' : ($note['type'] === 'reminder' ? 'exclamation-circle' : ($note['type'] === 'bonus' ? 'gift' : 'currency-rupee')); ?>"></i></div>
                        <div>
                            <div class="fw-bold"><?php echo $note['title']; ?></div>
                            <div class="text-muted small"><?php echo $note['desc']; ?></div>
                        </div>
                    </div>
                    <div class="text-muted small"><?php echo $note['time']; ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
