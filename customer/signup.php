<?php
$pageTitle = 'Sign Up | QuickCart';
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

        <h2 class="text-center">Create account</h2>
        <p class="text-center text-muted mb-4">Start ordering your daily essentials in minutes.</p>

        <form class="row g-3 needs-validation" novalidate>
            <div class="col-12">
                <label for="fullName" class="form-label">Full name</label>
                <input type="text" class="form-control" id="fullName" placeholder="Enter full name" required>
                <div class="invalid-feedback">Please enter your full name.</div>
            </div>

            <div class="col-md-6">
                <label for="mobile" class="form-label">Mobile number</label>
                <input type="tel" class="form-control" id="mobile" placeholder="98765 43210" required>
                <div class="invalid-feedback">Mobile number is required.</div>
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" placeholder="name@example.com" required>
                <div class="invalid-feedback">Please provide a valid email.</div>
            </div>

            <div class="col-md-6">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" placeholder="Create password" required>
                <div class="invalid-feedback">Please create a password.</div>
            </div>

            <div class="col-md-6">
                <label for="confirmPassword" class="form-label">Confirm password</label>
                <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm password" required>
                <div class="invalid-feedback">Passwords do not match.</div>
            </div>

            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="termsCheck" required>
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
    </div>
</div>

<?php require 'includes/footer.php'; ?>
