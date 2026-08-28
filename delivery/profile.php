<?php
$pageTitle = 'Profile';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
startSession();
requireDeliveryBoyLogin();
include __DIR__ . '/includes/data.php';

$deliveryBoyId = $_SESSION['delivery_boy_id'];
$deliveryBoy   = getDeliveryBoy();

$successMsg = '';
$errorMsg   = '';

// Handle Profile Update / Image Upload / Password Change
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed. Please try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'update_profile') {
            $phone         = sanitizeInput($_POST['phone'] ?? '');
            $email         = sanitizeInput($_POST['email'] ?? '');
            $vehicleType   = sanitizeInput($_POST['vehicle_type'] ?? '');
            $vehicleNumber = sanitizeInput($_POST['vehicle_number'] ?? '');
            $licenseNumber = sanitizeInput($_POST['license_number'] ?? '');

            if (!validatePhone($phone)) {
                $errorMsg = 'Please enter a valid 10-digit mobile number.';
            } elseif (!validateEmail($email)) {
                $errorMsg = 'Please enter a valid email address.';
            } else {
                // Check if email or phone is taken by another delivery boy
                $chk = $pdo->prepare('SELECT id FROM delivery_boys WHERE (email = ? OR phone = ?) AND id != ? LIMIT 1');
                $chk->execute([$email, $phone, $deliveryBoyId]);
                if ($chk->fetch()) {
                    $errorMsg = 'Email or phone number is already registered to another account.';
                } else {
                    $stmt = $pdo->prepare(
                        'UPDATE delivery_boys 
                         SET phone = ?, email = ?, vehicle_type = ?, vehicle_number = ?, license_number = ?, updated_at = NOW() 
                         WHERE id = ?'
                    );
                    $stmt->execute([$phone, $email, $vehicleType, $vehicleNumber, $licenseNumber, $deliveryBoyId]);
                    $successMsg = 'Profile details updated successfully!';
                    $deliveryBoy = getDeliveryBoy(); // Refresh data
                }
            }
        } elseif ($action === 'change_password') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword     = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            // Verify current password
            $stmt = $pdo->prepare('SELECT password FROM delivery_boys WHERE id = ? LIMIT 1');
            $stmt->execute([$deliveryBoyId]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($currentPassword, $user['password'])) {
                $errorMsg = 'Current password is incorrect.';
            } elseif ($newPassword !== $confirmPassword) {
                $errorMsg = 'New password and confirm password do not match.';
            } else {
                $pwdCheck = validatePasswordStrength($newPassword);
                if ($pwdCheck !== true) {
                    $errorMsg = is_array($pwdCheck) ? implode(' ', $pwdCheck) : $pwdCheck;
                } else {
                    $hashed = hashPassword($newPassword);
                    $upd = $pdo->prepare('UPDATE delivery_boys SET password = ?, updated_at = NOW() WHERE id = ?');
                    $upd->execute([$hashed, $deliveryBoyId]);
                    $successMsg = 'Password changed successfully!';
                }
            }
        } elseif ($action === 'upload_avatar') {
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
                $fileTmp   = $_FILES['profile_image']['tmp_name'];
                $fileName  = $_FILES['profile_image']['name'];
                $fileSize  = $_FILES['profile_image']['size'];
                $fileType  = $_FILES['profile_image']['type'];

                $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
                $allowedExt  = ['jpg', 'jpeg', 'png', 'webp'];
                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $fileTmp);
                finfo_close($finfo);

                if (!in_array($mimeType, $allowedMime) || !in_array($ext, $allowedExt)) {
                    $errorMsg = 'Invalid image format. Allowed formats: JPG, PNG, WEBP.';
                } elseif ($fileSize > 5 * 1024 * 1024) {
                    $errorMsg = 'File size exceeds 5MB limit.';
                } else {
                    $uploadDir = __DIR__ . '/../assets/uploads/profiles/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $newFileName = 'avatar_db_' . $deliveryBoyId . '_' . time() . '.' . $ext;
                    $targetPath  = $uploadDir . $newFileName;

                    if (move_uploaded_file($fileTmp, $targetPath)) {
                        // Delete old profile image if exists and not default
                        if (!empty($deliveryBoy['profile_image'])) {
                            $oldFile = $uploadDir . $deliveryBoy['profile_image'];
                            if (file_exists($oldFile)) @unlink($oldFile);
                        }

                        $upd = $pdo->prepare('UPDATE delivery_boys SET profile_image = ?, updated_at = NOW() WHERE id = ?');
                        $upd->execute([$newFileName, $deliveryBoyId]);
                        $successMsg = 'Profile picture updated successfully!';
                        $deliveryBoy = getDeliveryBoy();
                    } else {
                        $errorMsg = 'Failed to upload profile picture.';
                    }
                }
            } else {
                $errorMsg = 'Please select a valid image file to upload.';
            }
        }
    }
}

// Calculate total deliveries & rating from DB if available
$stmtDel = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE delivery_boy_id = ? AND order_status = 'delivered'");
$stmtDel->execute([$deliveryBoyId]);
$totalCompletedDeliveries = (int)$stmtDel->fetchColumn();

$dbAvatarPath = $deliveryBoy['profile_image'] ?? null;
$avatarSrc    = $dbAvatarPath 
    ? '../assets/uploads/profiles/' . htmlspecialchars($dbAvatarPath) 
    : 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80';

include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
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

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card-delivery p-3 p-md-4 text-center">
                <div class="position-relative d-inline-block mb-3">
                    <img src="<?php echo $avatarSrc; ?>" alt="Profile photo" class="rounded-circle" style="width:120px;height:120px;object-fit:cover;">
                    <button type="button" class="btn btn-sm btn-success rounded-circle position-absolute bottom-0 end-0 p-2" onclick="document.getElementById('avatarFileInput').click();" title="Change Avatar">
                        <i class="bi bi-camera"></i>
                    </button>
                </div>
                <form method="post" enctype="multipart/form-data" id="avatarForm" class="d-none">
                    <?php echo csrfTokenInput(); ?>
                    <input type="hidden" name="action" value="upload_avatar">
                    <input type="file" name="profile_image" id="avatarFileInput" accept="image/jpeg,image/png,image/webp" onchange="document.getElementById('avatarForm').submit();">
                </form>

                <h3 class="fw-bold mb-1"><?php echo htmlspecialchars($deliveryBoy['name'] ?? ''); ?></h3>
                <div class="text-muted mb-2"><?php echo htmlspecialchars($deliveryBoy['employee_id'] ?? ''); ?></div>
                <span class="online-pill mb-3 d-inline-block"><span class="status-dot"></span> <?php echo ucfirst($deliveryBoy['availability'] ?? 'offline'); ?></span>

                <div class="row g-2 mt-2 pt-3 border-top text-center">
                    <div class="col-6">
                        <div class="fw-bold fs-5"><?php echo number_format($totalCompletedDeliveries); ?></div>
                        <small class="text-muted">Deliveries</small>
                    </div>
                    <div class="col-6">
                        <div class="fw-bold fs-5">4.8 <i class="bi bi-star-fill text-warning fs-6"></i></div>
                        <small class="text-muted">Rating</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-delivery p-3 p-md-4 mb-3">
                <div class="card-header">
                    <h3>Partner Details</h3>
                    <button class="btn-delivery-outline btn btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#editProfileForm">
                        <i class="bi bi-pencil me-1"></i> Edit Profile
                    </button>
                </div>

                <div class="row g-3">
                    <div class="col-md-6"><div class="info-box"><small>Full Name</small><strong><?php echo htmlspecialchars($deliveryBoy['name'] ?? 'N/A'); ?></strong></div></div>
                    <div class="col-md-6"><div class="info-box"><small>Employee ID</small><strong><?php echo htmlspecialchars($deliveryBoy['employee_id'] ?? 'N/A'); ?></strong></div></div>
                    <div class="col-md-6"><div class="info-box"><small>Email</small><strong><?php echo htmlspecialchars($deliveryBoy['email'] ?? 'N/A'); ?></strong></div></div>
                    <div class="col-md-6"><div class="info-box"><small>Phone</small><strong><?php echo htmlspecialchars($deliveryBoy['phone'] ?? 'N/A'); ?></strong></div></div>
                    <div class="col-md-6"><div class="info-box"><small>Vehicle Type</small><strong><?php echo htmlspecialchars($deliveryBoy['vehicle_type'] ?? 'N/A'); ?></strong></div></div>
                    <div class="col-md-6"><div class="info-box"><small>Vehicle Number</small><strong><?php echo htmlspecialchars($deliveryBoy['vehicle_number'] ?? 'N/A'); ?></strong></div></div>
                    <div class="col-md-6"><div class="info-box"><small>License Number</small><strong><?php echo htmlspecialchars($deliveryBoy['license_number'] ?? 'N/A'); ?></strong></div></div>
                    <div class="col-md-6"><div class="info-box"><small>Join Date</small><strong><?php echo date('d M Y', strtotime($deliveryBoy['created_at'] ?? 'now')); ?></strong></div></div>
                </div>

                <!-- Collapsible Edit Profile Form -->
                <div class="collapse mt-4 pt-3 border-top" id="editProfileForm">
                    <h5 class="fw-bold mb-3">Update Profile Information</h5>
                    <form method="post">
                        <?php echo csrfTokenInput(); ?>
                        <input type="hidden" name="action" value="update_profile">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($deliveryBoy['phone'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($deliveryBoy['email'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Vehicle Type</label>
                                <input type="text" class="form-control" name="vehicle_type" value="<?php echo htmlspecialchars($deliveryBoy['vehicle_type'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Vehicle Number</label>
                                <input type="text" class="form-control" name="vehicle_number" value="<?php echo htmlspecialchars($deliveryBoy['vehicle_number'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">License Number</label>
                                <input type="text" class="form-control" name="license_number" value="<?php echo htmlspecialchars($deliveryBoy['license_number'] ?? ''); ?>">
                            </div>
                            <div class="col-12 text-end mt-3">
                                <button type="submit" class="btn btn-delivery-primary px-4">Save Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password Card -->
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h3>Change Password</h3>
                </div>
                <form method="post">
                    <?php echo csrfTokenInput(); ?>
                    <input type="hidden" name="action" value="change_password">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Current Password</label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">New Password</label>
                            <input type="password" class="form-control" name="new_password" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Confirm New Password</label>
                            <input type="password" class="form-control" name="confirm_password" required>
                        </div>
                        <div class="col-12 text-end mt-3">
                            <button type="submit" class="btn btn-delivery-primary px-4">Update Password</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
