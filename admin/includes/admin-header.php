<?php
require_once __DIR__ . '/../../config/auth.php';
startSession();
if (basename($_SERVER['PHP_SELF'] ?? '') !== 'login.php') {
    requireAdminLogin();
}

$adminUser = null;
$adminNotifCount = 0;
if (isAdminLoggedIn()) {
    if (isset($pdo)) {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ? LIMIT 1");
        $stmt->execute([$_SESSION['admin_id']]);
        $adminUser = $stmt->fetch();
        
        $stmtNotif = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE (admin_id = ? OR (admin_id IS NULL AND user_id IS NULL AND delivery_boy_id IS NULL)) AND is_read = 0");
        $stmtNotif->execute([$_SESSION['admin_id']]);
        $adminNotifCount = $stmtNotif->fetchColumn();
    }
}

$currentPage = basename($_SERVER['PHP_SELF'] ?? 'dashboard.php');
$adminNav = [
    ['label' => 'Dashboard', 'link' => 'dashboard.php', 'icon' => 'bi-grid-1x2-fill'],
    ['label' => 'Categories', 'link' => 'categories.php', 'icon' => 'bi-tags-fill'],
    ['label' => 'Sub Categories', 'link' => 'subcategories.php', 'icon' => 'bi-diagram-3-fill'],
    ['label' => 'Products', 'link' => 'products.php', 'icon' => 'bi-box-seam'],
    ['label' => 'Inventory', 'link' => 'inventory.php', 'icon' => 'bi-clipboard-data'],
    ['label' => 'Inventory History', 'link' => 'inventory-history.php', 'icon' => 'bi-clock-history'],
    ['label' => 'Manage Orders', 'link' => 'orders.php', 'icon' => 'bi-bag-check'],
    ['label' => 'Customers', 'link' => 'customers.php', 'icon' => 'bi-people-fill'],
    ['label' => 'Delivery Boys', 'link' => 'delivery-boys.php', 'icon' => 'bi-truck'],
    ['label' => 'Coupons', 'link' => 'coupons.php', 'icon' => 'bi-ticket-perforated-fill'],
    ['label' => 'Offers', 'link' => 'offers.php', 'icon' => 'bi-megaphone-fill'],
    ['label' => 'Banners', 'link' => 'banners.php', 'icon' => 'bi-image-fill'],
    ['label' => 'Payments', 'link' => 'payments.php', 'icon' => 'bi-credit-card-2-front-fill'],
    ['label' => 'Reviews & Ratings', 'link' => 'reviews.php', 'icon' => 'bi-star-fill'],
    ['label' => 'Notifications', 'link' => 'notifications.php', 'icon' => 'bi-bell-fill'],
    ['label' => 'Reports', 'link' => 'reports.php', 'icon' => 'bi-bar-chart-fill'],
    ['label' => 'Sales Report', 'link' => 'sales-report.php', 'icon' => 'bi-graph-up-arrow'],
    ['label' => 'Order Report', 'link' => 'order-report.php', 'icon' => 'bi-clipboard-check'],
    ['label' => 'Customer Report', 'link' => 'customer-report.php', 'icon' => 'bi-person-lines-fill'],
    ['label' => 'Product Report', 'link' => 'product-report.php', 'icon' => 'bi-box2-heart'],
    ['label' => 'Admin Profile', 'link' => 'profile.php', 'icon' => 'bi-person-circle'],
    ['label' => 'Settings', 'link' => 'settings.php', 'icon' => 'bi-gear-fill'],
    ['label' => 'Logout', 'link' => '../logout.php', 'icon' => 'bi-box-arrow-left'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Admin Dashboard'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
    <div class="admin-shell d-flex">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <div class="admin-brand-mark">Q</div>
                <div>
                    <div class="admin-brand-name">QuickCart</div>
                    <div class="admin-brand-sub">Admin Console</div>
                </div>
            </div>

            <nav class="admin-nav">
                <div class="admin-nav-group">
                    <?php foreach ($adminNav as $nav): ?>
                        <?php $active = $currentPage === basename($nav['link']) ? 'active' : ''; ?>
                        <a href="<?php echo $nav['link']; ?>" class="admin-nav-item <?php echo $active; ?>">
                            <i class="bi <?php echo $nav['icon']; ?>"></i>
                            <span><?php echo $nav['label']; ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </nav>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="d-flex justify-content-between align-items-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-admin-outline d-lg-none" type="button" data-sidebar-toggle>
                            <i class="bi bi-list"></i>
                        </button>
                        <div>
                            <div class="fw-bold text-dark"><?php echo isset($pageTitle) ? $pageTitle : 'Dashboard'; ?></div>
                            <small class="text-muted">Quick Commerce Admin</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <div class="position-relative">
                            <button class="btn btn-admin-outline" type="button">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                        <a href="notifications.php" class="btn btn-admin-outline position-relative">
                            <i class="bi bi-bell"></i>
                            <?php if ($adminNotifCount > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?php echo $adminNotifCount; ?></span>
                            <?php endif; ?>
                        </a>
                        <div class="dropdown">
                            <button class="btn btn-admin-outline dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                <img src="<?php echo !empty($adminUser['profile_image']) ? '../assets/uploads/profiles/' . htmlspecialchars($adminUser['profile_image']) : 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80'; ?>" alt="Admin avatar" class="avatar-sm">
                                <span><?php echo htmlspecialchars($adminUser['name'] ?? 'Admin'); ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                                <li><a class="dropdown-item" href="settings.php">Settings</a></li>
                                <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>

            <main class="admin-content">
