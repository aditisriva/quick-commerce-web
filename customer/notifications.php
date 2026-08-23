<?php
$pageTitle = 'Notifications | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="container py-4">
    <div class="page-hero">
        <div class="breadcrumb">Profile / Notifications</div>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 class="section-title mb-1">Notifications</h1>
                <div class="section-subtitle mb-0">Stay updated with your orders and offers</div>
            </div>
            <button class="btn btn-outline-success" type="button">Mark all as read</button>
        </div>
    </div>

    <div class="row g-3">
        <?php foreach ($notifications as $notification): ?>
            <div class="col-12">
                <div class="notification-card">
                    <div class="notif-icon"><i class="bi bi-<?php echo strtolower($notification['type']) === 'orders' ? 'bag' : (strtolower($notification['type']) === 'offers' ? 'gift' : (strtolower($notification['type']) === 'payments' ? 'wallet2' : 'bell')); ?>"></i></div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="fw-bold"><?php echo $notification['title']; ?></div>
                                <div class="text-muted small mt-1"><?php echo $notification['message']; ?></div>
                            </div>
                            <?php if ($notification['unread']): ?>
                                <span class="unread-mark"></span>
                            <?php endif; ?>
                        </div>
                        <div class="small text-muted mt-2"><?php echo $notification['type']; ?> • <?php echo $notification['time']; ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
