<?php
$pageTitle = 'Login';
require '../config/database.php';
require '../config/auth.php';
startSession();
if (isDeliveryBoyLoggedIn()) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Security verification failed. Please try again.';
    } else {
        $stmt = $pdo->prepare('SELECT id, password, status FROM delivery_boys WHERE phone = ? OR email = ? LIMIT 1');
        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $stmt->execute([$identifier, $identifier]);
        $deliveryBoy = $stmt->fetch();
        if ($deliveryBoy && $deliveryBoy['status'] === 'active' && password_verify((string) ($_POST['password'] ?? ''), $deliveryBoy['password'])) {
            loginDeliveryBoy($deliveryBoy['id']);
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Invalid phone/email or password.';
    }
}
require __DIR__ . '/includes/header.php';
?>

<div class="delivery-login-shell">
    <div class="delivery-login-card">
        <div class="login-visual">
            <div class="login-visual-inner">
                <div class="login-illustration">
                    <i class="bi bi-bicycle"></i>
                </div>
                <h3 class="fw-bold mb-2">Deliver fast. Earn smarter.</h3>
                <p class="text-muted mb-0">Manage orders, pickups, and customer updates from one smart dashboard.</p>
            </div>
        </div>

        <div class="login-form-wrap">
            <div class="login-brand">
                <div class="brand-mark">Q</div>
                <div>
                    <div class="brand-title">QuickCart</div>
                    <small class="text-muted">Delivery Partner Portal</small>
                </div>
            </div>

            <h1>Welcome back</h1>
            <p>Sign in to continue your shift.</p>

            <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
            <form action="login.php" method="post">
                <?php echo csrfTokenInput(); ?>
                <div class="mb-3">
                    <label for="deliveryPhone" class="form-label fw-semibold">Phone number</label>
                    <input type="tel" class="form-control" id="deliveryPhone" name="identifier" placeholder="Enter your mobile number">
                </div>

                <div class="mb-3 password-row">
                    <label for="deliveryPassword" class="form-label fw-semibold">Password</label>
                    <input type="password" class="form-control" id="deliveryPassword" name="password" placeholder="Enter your password">
                    <button type="button" class="btn-show-pass" aria-label="Show password">
                        <i class="bi bi-eye-slash"></i>
                    </button>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="rememberMe" checked>
                        <label class="form-check-label" for="rememberMe">Remember me</label>
                    </div>
                    <a href="help.php" class="text-success fw-semibold small">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-delivery-primary w-100 py-3 mb-3">Login to dashboard</button>
                <p class="text-center small text-muted mb-0">Need support? <a href="help.php" class="text-success fw-semibold">Contact support</a></p>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
