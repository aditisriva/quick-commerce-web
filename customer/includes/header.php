<?php
if (function_exists('startSession')) startSession();
$customerCartCount = 0;
$customerUnreadCount = 0;
if (function_exists('isUserLoggedIn') && isUserLoggedIn() && isset($pdo)) {
    $customerUserId = (int) getCurrentUserId();
    $cartCountStmt = $pdo->prepare('SELECT COALESCE(SUM(ci.quantity), 0) FROM cart c JOIN cart_items ci ON ci.cart_id = c.id WHERE c.user_id = ?');
    $cartCountStmt->execute([$customerUserId]);
    $customerCartCount = (int) $cartCountStmt->fetchColumn();
    $notificationCountStmt = $pdo->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0');
    $notificationCountStmt->execute([$customerUserId]);
    $customerUnreadCount = (int) $notificationCountStmt->fetchColumn();
}
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$navItems = [
    ['label' => 'Home', 'link' => 'index.php'],
    ['label' => 'Products', 'link' => 'products.php'],
    ['label' => 'Offers', 'link' => 'products.php'],
    ['label' => 'Profile', 'link' => 'profile.php'],
    ['label' => 'Cart', 'link' => 'cart.php']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Quick Commerce'; ?></title>
    <meta name="description" content="Quick Commerce customer panel UI for groceries and essentials delivery.">
    <?php if (function_exists('generateCSRFToken')): ?><meta name="csrf-token" content="<?php echo htmlspecialchars(generateCSRFToken()); ?>"><?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="top-alert-bar">
        <div class="container d-flex justify-content-between align-items-center small">
            <span>Free delivery on orders above ₹499</span>
            <span>Same-day delivery available</span>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <div class="brand-mark">Q</div>
                <div>
                    <span class="brand-name">QuickCart</span>
                    <small class="brand-subtitle">Fresh & fast</small>
                </div>
            </a>

            <div class="d-none d-lg-flex align-items-center gap-3 flex-grow-1 mx-4">
                <div class="location-pill">
                    <i class="bi bi-geo-alt"></i>
                    <div>
                        <span class="small text-muted d-block">Deliver to</span>
                        <strong>Noida, Sector 18</strong>
                    </div>
                </div>

                <form class="flex-grow-1 search-wrap" role="search" method="get" action="products.php">
                    <i class="bi bi-search"></i>
                    <input type="search" class="form-control" name="search" placeholder="Search groceries, snacks, essentials..." aria-label="Search products">
                </form>
            </div>

            <div class="header-actions d-flex align-items-center gap-2 ms-auto">
                <button class="btn btn-light d-none d-lg-inline-flex align-items-center gap-2" type="button">
                    <i class="bi bi-list"></i>
                    Categories
                </button>

                <a href="login.php" class="btn btn-sm btn-outline-success d-none d-md-inline-flex align-items-center gap-2">
                    <i class="bi bi-person-circle"></i>
                    Login
                </a>

                <div class="dropdown d-none d-lg-block">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person"></i>
                        Profile
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end menu-card">
                        <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i>My Profile</a></li>
                        <li><a class="dropdown-item" href="orders.php"><i class="bi bi-bag me-2"></i>My Orders</a></li>
                        <li><a class="dropdown-item" href="wishlist.php"><i class="bi bi-heart me-2"></i>Wishlist</a></li>
                        <li><a class="dropdown-item" href="coupons.php"><i class="bi bi-ticket-perforated me-2"></i>Coupons</a></li>
                        <li><a class="dropdown-item" href="addresses.php"><i class="bi bi-geo-alt me-2"></i>Addresses</a></li>
                        <li><a class="dropdown-item" href="help.php"><i class="bi bi-question-circle me-2"></i>Help & Support</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>

                <a href="cart.php" class="btn btn-success cart-button position-relative">
                    <i class="bi bi-cart3"></i>
                    <span>Cart</span>
                    <span class="cart-count"><?php echo $customerCartCount; ?></span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNav" aria-controls="mobileNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </div>

        <div class="collapse navbar-collapse bg-white border-top d-lg-none" id="mobileNav">
            <div class="container py-3">
                <form class="mobile-search mb-3">
                    <i class="bi bi-search"></i>
                    <input type="search" class="form-control" placeholder="Search products">
                </form>
                <div class="d-flex flex-wrap gap-2">
                    <a href="index.php" class="btn btn-sm btn-light">Home</a>
                    <a href="products.php" class="btn btn-sm btn-light">Products</a>
                    <a href="orders.php" class="btn btn-sm btn-light">Orders</a>
                    <a href="profile.php" class="btn btn-sm btn-light">Profile</a>
                    <a href="login.php" class="btn btn-sm btn-success">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
