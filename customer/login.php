<?php
$pageTitle = 'Login | QuickCart';
require '../config/database.php';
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

        <form class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="loginIdentifier" class="form-label">Mobile number or email</label>
                <input type="text" class="form-control" id="loginIdentifier" placeholder="Enter mobile or email" required>
                <div class="invalid-feedback">Please enter a valid mobile number or email.</div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" placeholder="Enter password" required>
                <div class="invalid-feedback">Password is required.</div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>
                <a href="#" class="text-success small fw-semibold">Forgot password?</a>
            </div>

            <button type="submit" class="btn btn-success w-100 mb-3">Login</button>
            <button type="button" class="btn btn-outline-success w-100 mb-3">Use OTP instead</button>

            <div class="text-center small text-muted mb-0">Don’t have an account? <a href="signup.php" class="text-success fw-semibold">Sign up</a></div>
            <p class="small text-center text-muted mt-3 mb-0">By continuing, you agree to our <a href="#" class="text-success">Terms</a> and <a href="#" class="text-success">Privacy Policy</a>.</p>
        </form>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
