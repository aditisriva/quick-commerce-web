<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
startSession();
if (basename($_SERVER['PHP_SELF'] ?? '') !== 'login.php') {
    requireDeliveryBoyLogin();
}
include __DIR__ . '/data.php';

$currentPage = basename($_SERVER['PHP_SELF'] ?? 'dashboard.php');
$pageTitle   = $pageTitle ?? 'Dashboard';

// Load the real delivery boy from DB
$deliveryBoy   = getDeliveryBoy();
$unreadCount   = getUnreadNotificationCount();
$availability  = $deliveryBoy['availability'] ?? 'offline';
$dbAvatarPath  = $deliveryBoy['profile_image'] ?? null;
$avatarSrc     = $dbAvatarPath
    ? '../assets/uploads/profiles/' . htmlspecialchars($dbAvatarPath)
    : 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80';
$displayName   = htmlspecialchars($deliveryBoy['name'] ?? 'Delivery Boy');

// Status toggle CSS class
$statusToggleClass = ($availability === 'online') ? 'online' : (($availability === 'busy') ? 'busy' : 'offline');
$statusToggleText  = ucfirst($availability);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | QuickCart Delivery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/delivery.css">
</head>
<body class="delivery-body">
    <div class="delivery-app">
        <?php include __DIR__ . '/sidebar.php'; ?>

        <div class="delivery-main">
            <header class="delivery-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn delivery-menu-toggle d-lg-none" type="button" data-sidebar-toggle>
                        <i class="bi bi-list"></i>
                    </button>
                    <div class="brand-inline d-flex align-items-center gap-2">
                        <div class="brand-mark">Q</div>
                        <div class="brand-label">QuickDeliver</div>
                    </div>
                </div>

                <div class="topbar-title"><?php echo $pageTitle; ?></div>

                <div class="topbar-actions">
                    <button class="status-toggle <?php echo $statusToggleClass; ?>"
                            type="button"
                            id="onlineStatusToggle"
                            data-current-status="<?php echo htmlspecialchars($availability); ?>"
                            aria-label="Toggle online status">
                        <span class="status-dot"></span>
                        <span class="status-text"><?php echo $statusToggleText; ?></span>
                    </button>
                    <a href="notifications.php" class="topbar-icon" aria-label="Notifications">
                        <i class="bi bi-bell"></i>
                        <?php if ($unreadCount > 0): ?>
                            <span class="badge-pill" id="notifBadge"><?php echo $unreadCount; ?></span>
                        <?php else: ?>
                            <span class="badge-pill d-none" id="notifBadge">0</span>
                        <?php endif; ?>
                    </a>
                    <a href="profile.php" class="avatar-wrap" aria-label="Profile">
                        <img src="<?php echo $avatarSrc; ?>" alt="<?php echo $displayName; ?>" class="avatar-img">
                    </a>
                </div>
            </header>

            <main class="delivery-content">
