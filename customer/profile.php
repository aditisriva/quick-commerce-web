<?php
$pageTitle = 'Profile | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="container py-4">
    <div class="profile-card">
        <div class="profile-banner d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <img class="profile-avatar" src="<?php echo $account['profileImage']; ?>" alt="Profile picture">
                <div>
                    <h3 class="mb-1"><?php echo $account['name']; ?></h3>
                    <div class="text-muted"><?php echo $account['email']; ?></div>
                    <div class="text-muted"><?php echo $account['phone']; ?></div>
                </div>
            </div>
            <button class="btn btn-success" type="button">Edit Profile</button>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-md-6 col-xl-4">
            <a href="orders.php" class="quick-link-card d-block">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold">My Orders</div>
                        <div class="text-muted small">Track active and past orders</div>
                    </div>
                    <i class="bi bi-bag fs-4 text-success"></i>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-4">
            <a href="wishlist.php" class="quick-link-card d-block">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold">Wishlist</div>
                        <div class="text-muted small">Saved favourites</div>
                    </div>
                    <i class="bi bi-heart fs-4 text-success"></i>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-4">
            <a href="addresses.php" class="quick-link-card d-block">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold">Saved Addresses</div>
                        <div class="text-muted small">Manage delivery locations</div>
                    </div>
                    <i class="bi bi-geo-alt fs-4 text-success"></i>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-4">
            <a href="coupons.php" class="quick-link-card d-block">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold">Coupons</div>
                        <div class="text-muted small">Redeem offers & discounts</div>
                    </div>
                    <i class="bi bi-ticket-perforated fs-4 text-success"></i>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-4">
            <a href="notifications.php" class="quick-link-card d-block">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold">Notifications</div>
                        <div class="text-muted small">Offers, account and order updates</div>
                    </div>
                    <i class="bi bi-bell fs-4 text-success"></i>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-4">
            <a href="help.php" class="quick-link-card d-block">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold">Help & Support</div>
                        <div class="text-muted small">FAQs and ticket support</div>
                    </div>
                    <i class="bi bi-question-circle fs-4 text-success"></i>
                </div>
            </a>
        </div>
    </div>

    <div class="section-card mt-4">
        <h4 class="mb-3">Settings</h4>
        <div class="list-group list-group-flush">
            <a href="#" class="list-group-item list-group-item-action">Change Password</a>
            <a href="#" class="list-group-item list-group-item-action">Notification Preferences</a>
            <a href="#" class="list-group-item list-group-item-action">Privacy</a>
            <a href="#" class="list-group-item list-group-item-action">Terms</a>
            <a href="index.php" class="list-group-item list-group-item-action text-danger">Logout</a>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
