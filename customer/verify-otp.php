<?php
$pageTitle = 'Verify OTP | QuickCart';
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

        <h2 class="text-center">Verify OTP</h2>
        <p class="text-center text-muted mb-4">We sent a 6-digit code to +91 98765 43210.</p>

        <div class="otp-boxes" aria-label="OTP input">
            <input type="text" inputmode="numeric" maxlength="1" aria-label="Digit 1">
            <input type="text" inputmode="numeric" maxlength="1" aria-label="Digit 2">
            <input type="text" inputmode="numeric" maxlength="1" aria-label="Digit 3">
            <input type="text" inputmode="numeric" maxlength="1" aria-label="Digit 4">
            <input type="text" inputmode="numeric" maxlength="1" aria-label="Digit 5">
            <input type="text" inputmode="numeric" maxlength="1" aria-label="Digit 6">
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="timer-pill"><i class="bi bi-clock"></i> 00:42</span>
            <a href="login.php" class="text-success small fw-semibold">Change mobile number</a>
        </div>

        <button type="button" class="btn btn-success w-100 mb-3">Verify</button>
        <button type="button" class="btn btn-outline-success w-100">Resend OTP</button>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
