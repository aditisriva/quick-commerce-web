<?php
$pageTitle = 'Profile';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Load current admin data
$adminId = $_SESSION['admin_id'];
$stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->execute([$adminId]);
$admin = $stmt->fetch();

if (!$admin) {
    echo '<div class="alert alert-danger m-3">Admin account not found.</div>';
    include 'includes/admin-footer.php';
    exit;
}

// Handle POST: Update Profile or Change Password
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $action = $_POST['action'] ?? '';

        // UPDATE PROFILE
        if ($action === 'update_profile') {
            $name = sanitizeInput($_POST['name'] ?? '');
            $email = sanitizeInput($_POST['email'] ?? '');
            $phone = sanitizeInput($_POST['phone'] ?? '');

            if (empty($name) || empty($email)) {
                $errorMsg = 'Name and Email are required.';
            } else {
                // Check email uniqueness excluding self
                $chk = $pdo->prepare("SELECT id FROM admins WHERE email = ? AND id != ? LIMIT 1");
                $chk->execute([$email, $adminId]);
                if ($chk->fetch()) {
                    $errorMsg = 'Another admin with this email already exists.';
                } else {
                    $imageName = $admin['profile_image'];

                    // Profile Image Upload
                    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
                        $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                            if ($imageName && file_exists(__DIR__ . '/../assets/uploads/admin_profiles/' . $imageName)) {
                                @unlink(__DIR__ . '/../assets/uploads/admin_profiles/' . $imageName);
                            }
                            $imageName = 'admin_' . $adminId . '_' . time() . '.' . $ext;
                            $target = __DIR__ . '/../assets/uploads/admin_profiles/';
                            if (!is_dir($target)) mkdir($target, 0755, true);
                            move_uploaded_file($_FILES['profile_image']['tmp_name'], $target . $imageName);
                        }
                    }

                    $stmt = $pdo->prepare("UPDATE admins SET name = ?, email = ?, phone = ?, profile_image = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$name, $email, $phone, $imageName, $adminId]);

                    // Update session name
                    $_SESSION['admin_name'] = $name;
                    
                    $successMsg = 'Profile updated successfully!';
                    
                    // Refresh admin data
                    $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
                    $stmt->execute([$adminId]);
                    $admin = $stmt->fetch();
                }
            }
        }

        // CHANGE PASSWORD
        elseif ($action === 'change_password') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                $errorMsg = 'All password fields are required.';
            } elseif ($newPassword !== $confirmPassword) {
                $errorMsg = 'New password and confirm password do not match.';
            } elseif (strlen($newPassword) < 6) {
                $errorMsg = 'New password must be at least 6 characters.';
            } elseif (!verifyPassword($currentPassword, $admin['password'])) {
                $errorMsg = 'Current password is incorrect.';
            } else {
                $hashedNew = hashPassword($newPassword);
                $stmt = $pdo->prepare("UPDATE admins SET password = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$hashedNew, $adminId]);
                $successMsg = 'Password changed successfully!';
            }
        }
    }
}

$profileImg = !empty($admin['profile_image']) ? '../assets/uploads/admin_profiles/' . htmlspecialchars($admin['profile_image']) : 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=200&q=80';
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Admin Profile</h1>
        <p class="page-subtitle">Manage your account details and security settings.</p>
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

<div class="row g-3">
    <!-- Profile Info -->
    <div class="col-lg-8">
        <div class="panel-card mb-3">
            <div class="section-heading"><h3>Profile Information</h3></div>
            <form method="post" enctype="multipart/form-data" class="row g-3 mt-1">
                <?php echo csrfTokenInput(); ?>
                <input type="hidden" name="action" value="update_profile">
                <div class="col-md-3 text-center">
                    <img src="<?php echo $profileImg; ?>" class="rounded-circle mb-2 border" alt="Profile" style="width: 100px; height: 100px; object-fit: cover;">
                    <input type="file" name="profile_image" class="form-control form-control-sm mt-2" accept="image/*">
                    <small class="text-muted">JPG, PNG, WebP</small>
                </div>
                <div class="col-md-9">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($admin['name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($admin['phone']); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-control" value="<?php echo ucfirst(str_replace('_', ' ', $admin['role'])); ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Account Status</label>
                            <input type="text" class="form-control" value="<?php echo ucfirst($admin['status']); ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Member Since</label>
                            <input type="text" class="form-control" value="<?php echo date('d M Y', strtotime($admin['created_at'])); ?>" readonly>
                        </div>
                    </div>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-admin-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Change Password -->
    <div class="col-lg-4">
        <div class="panel-card">
            <div class="section-heading"><h3>Change Password</h3></div>
            <form method="post" class="row g-3 mt-1">
                <?php echo csrfTokenInput(); ?>
                <input type="hidden" name="action" value="change_password">
                <div class="col-12">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control" required autocomplete="current-password">
                </div>
                <div class="col-12">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" required autocomplete="new-password" minlength="6">
                </div>
                <div class="col-12">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" required autocomplete="new-password" minlength="6">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-admin-primary w-100">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
