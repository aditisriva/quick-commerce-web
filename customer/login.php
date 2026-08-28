<?php
$pageTitle = 'Login | QuickCart';
require '../config/database.php';
require '../config/auth.php';

startSession();

// Redirect if already logged in
if (isUserLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security verification failed. Please try again.';
    }
    
    if (empty($errors)) {
        // Get and sanitize input
        $identifier = sanitizeInput($_POST['loginIdentifier'] ?? ''); // Can be email or phone
        $password = $_POST['password'] ?? '';
        
        // Validation
        if (empty($identifier)) {
            $errors[] = 'Please enter your mobile number or email';
        }
        
        if (empty($password)) {
            $errors[] = 'Password is required';
        }
        
        // Authenticate user
        if (empty($errors)) {
            try {
                // Try to find user by email or phone
                $stmt = $pdo->prepare("SELECT id, password, name, status FROM users WHERE email = ? OR phone = ? LIMIT 1");
                $stmt->execute([$identifier, $identifier]);
                $user = $stmt->fetch();
                
                if ($user && verifyPassword($password, $user['password'])) {
                    if ($user['status'] === 'inactive') {
                        $errors[] = 'Your account has been deactivated. Please contact support.';
                    } else {
                        // Login successful
                        loginUser($user['id']);
                        $success = true;
                        
                        // Redirect to requested page or home
                        $redirectUrl = $_SESSION['redirect_after_login'] ?? 'index.php';
                        unset($_SESSION['redirect_after_login']);
                        
                        header('Refresh: 1; url=' . $redirectUrl);
                    }
                } else {
                    $errors[] = 'Invalid mobile number/email or password';
                }
            } catch (PDOException $e) {
                error_log('Database error during login: ' . $e->getMessage());
                $errors[] = 'An error occurred during login. Please try again.';
            }
        }
    }
}
require 'includes/header.php';
?>

<div class="auth-shell">
    <div class="auth-card">
        <div class="auth-logo">
            <a href="index.php" class="navbar-brand d-flex align-items-center gap-2">
                <div class="brand-mark">Q</div>
                <div>
                    <span class="brand-name">QuickCart</span>
                    <small class="brand-subtitle">Fresh & fast</small>
                </div>
            </a>
        </div>

        <h2 class="text-center">Welcome back</h2>
        <p class="text-center text-muted mb-4">Sign in to continue your grocery essentials orders.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php foreach ($errors as $error): ?>
                    <div>• <?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Login successful. Redirecting...
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php else: ?>
            <form method="POST" class="needs-validation" novalidate>
                <?php echo csrfTokenInput(); ?>
                
                <div class="mb-3">
                    <label for="loginIdentifier" class="form-label">Mobile number or email</label>
                    <input type="text" class="form-control" id="loginIdentifier" name="loginIdentifier" placeholder="Enter mobile or email" required value="<?php echo htmlspecialchars($_POST['loginIdentifier'] ?? ''); ?>">
                    <div class="invalid-feedback">Please enter a valid mobile number or email.</div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
                    <div class="invalid-feedback">Password is required.</div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="rememberMe" name="rememberMe">
                        <label class="form-check-label" for="rememberMe">Remember me</label>
                    </div>
                    <a href="#" class="text-success small fw-semibold">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-success w-100 mb-3">Login</button>
                <button type="button" class="btn btn-outline-success w-100 mb-3" disabled title="OTP login coming soon">Use OTP instead</button>

                <div class="text-center small text-muted mb-0">Don't have an account? <a href="signup.php" class="text-success fw-semibold">Sign up</a></div>
                <p class="small text-center text-muted mt-3 mb-0">By continuing, you agree to our <a href="#" class="text-success">Terms</a> and <a href="#" class="text-success">Privacy Policy</a>.</p>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
