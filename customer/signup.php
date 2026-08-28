<?php
$pageTitle = 'Sign Up | QuickCart';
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
        $fullName = sanitizeInput($_POST['fullName'] ?? '');
        $phone = preg_replace('/\D/', '', $_POST['phone'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirmPassword'] ?? '';
        
        // Validation
        if (empty($fullName)) {
            $errors[] = 'Full name is required';
        }
        
        if (empty($phone) || !validatePhone($phone)) {
            $errors[] = 'Please enter a valid 10-digit phone number';
        }
        
        if (empty($email) || !validateEmail($email)) {
            $errors[] = 'Please enter a valid email address';
        }
        
        if (empty($password)) {
            $errors[] = 'Password is required';
        }
        
        $passwordStrengthErrors = validatePasswordStrength($password);
        if ($passwordStrengthErrors !== true) {
            $errors = array_merge($errors, $passwordStrengthErrors);
        }
        
        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match';
        }
        
        // Check if email or phone already exists
        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR phone = ? LIMIT 1");
                $stmt->execute([$email, $phone]);
                if ($stmt->rowCount() > 0) {
                    $errors[] = 'Email or phone number already registered';
                }
            } catch (PDOException $e) {
                error_log('Database error: ' . $e->getMessage());
                $errors[] = 'An error occurred. Please try again later.';
            }
        }
        
        // Register user if no errors
        if (empty($errors)) {
            try {
                $hashedPassword = hashPassword($password);
                
                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, status) VALUES (?, ?, ?, ?, 'active')");
                $stmt->execute([$fullName, $email, $phone, $hashedPassword]);
                
                $userId = $pdo->lastInsertId();
                
                // Create empty cart for user
                $cartStmt = $pdo->prepare("INSERT INTO cart (user_id) VALUES (?)");
                $cartStmt->execute([$userId]);
                
                // Log the user in
                loginUser($userId);
                
                $success = true;
                // Redirect to home after 2 seconds
                header('Refresh: 2; url=index.php');
                
            } catch (PDOException $e) {
                error_log('Database error during registration: ' . $e->getMessage());
                $errors[] = 'An error occurred during registration. Please try again.';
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

        <h2 class="text-center">Create account</h2>
        <p class="text-center text-muted mb-4">Start ordering your daily essentials in minutes.</p>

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
                <strong>Success!</strong> Account created successfully. Redirecting to home...
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php else: ?>
            <form method="POST" class="row g-3 needs-validation" novalidate>
                <?php echo csrfTokenInput(); ?>
                
                <div class="col-12">
                    <label for="fullName" class="form-label">Full name</label>
                    <input type="text" class="form-control" id="fullName" name="fullName" placeholder="Enter full name" required value="<?php echo htmlspecialchars($_POST['fullName'] ?? ''); ?>">
                    <div class="invalid-feedback">Please enter your full name.</div>
                </div>

                <div class="col-md-6">
                    <label for="phone" class="form-label">Mobile number</label>
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="98765 43210" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    <div class="invalid-feedback">Mobile number is required.</div>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    <div class="invalid-feedback">Please provide a valid email.</div>
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Create password" required>
                    <div class="invalid-feedback">Please create a password.</div>
                </div>

                <div class="col-md-6">
                    <label for="confirmPassword" class="form-label">Confirm password</label>
                    <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Confirm password" required>
                    <div class="invalid-feedback">Passwords do not match.</div>
                </div>

                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="termsCheck" name="termsCheck" required>
                        <label class="form-check-label" for="termsCheck">I agree to the <a href="#" class="text-success">Terms</a> and <a href="#" class="text-success">Privacy Policy</a></label>
                        <div class="invalid-feedback">You must agree before submitting.</div>
                    </div>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-success w-100">Create account</button>
                </div>

                <div class="col-12 text-center small text-muted mb-0">
                    Already have an account? <a href="login.php" class="text-success fw-semibold">Login</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php require 'includes/footer.php'; ?>

