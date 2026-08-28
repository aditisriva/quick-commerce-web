<?php
$pageTitle = 'Admin Login';
require '../config/database.php';
require '../config/auth.php';
startSession();
if (isAdminLoggedIn()) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Security verification failed. Please try again.';
    } else {
        $stmt = $pdo->prepare('SELECT id, password, role, status FROM admins WHERE email = ? LIMIT 1');
        $stmt->execute([trim((string) ($_POST['email'] ?? ''))]);
        $admin = $stmt->fetch();
        if ($admin && $admin['status'] === 'active' && password_verify((string) ($_POST['password'] ?? ''), $admin['password'])) {
            loginAdmin($admin['id'], $admin['role']);
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Invalid email or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        body {
            background: linear-gradient(135deg, #eefaf2 0%, #f4f7f5 100%);
        }
        .login-shell {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 2rem;
        }
        .login-card {
            width: min(100%, 460px);
            background: #fff;
            border: 1px solid var(--admin-border);
            border-radius: 24px;
            box-shadow: var(--admin-shadow);
            padding: 2rem;
        }
        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            margin-bottom: 1.2rem;
        }
        .brand-wrap .admin-brand-mark {
            width: 50px;
            height: 50px;
            font-size: 1.3rem;
        }
        .login-heading {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 0.35rem;
        }
        .login-subtext {
            color: var(--admin-muted);
            margin-bottom: 1.4rem;
        }
        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: #f8faf9;
            border-color: var(--admin-border);
        }
        .login-card .form-control {
            border-left: none;
        }
        .form-check-label,
        .muted-link {
            color: var(--admin-muted);
            font-size: 0.9rem;
        }
        .login-btn {
            width: 100%;
            margin-top: 0.5rem;
        }
        .error-box {
            background: rgba(239,68,68,0.08);
            border: 1px solid rgba(239,68,68,0.15);
            color: #b91c1c;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            margin-bottom: 1rem;
            display: none;
        }
        .error-box.show { display: block; }
    </style>
</head>
<body>
    <div class="login-shell">
        <div class="login-card">
            <div class="brand-wrap">
                <div class="admin-brand-mark">Q</div>
                <div>
                    <div class="fw-bold fs-5">QuickCart</div>
                    <small class="text-muted">Admin Portal</small>
                </div>
            </div>

            <h1 class="login-heading">Welcome back</h1>
            <p class="login-subtext">Sign in to manage your store, orders, customers, and inventory.</p>

            <?php if ($error): ?><div class="error-box show" id="loginError"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

            <form action="login.php" method="post" novalidate>
                <?php echo csrfTokenInput(); ?>
                <div class="mb-3">
                    <label class="form-label" for="adminEmail">Email address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="adminEmail" name="email" placeholder="admin@quickcart.com" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="adminPassword">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="adminPassword" name="password" placeholder="Enter password" required>
                        <button type="button" class="btn btn-outline-secondary" data-password-toggle>
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">Remember me</label>
                    </div>
                    <a href="#" class="muted-link text-decoration-none">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-admin-primary login-btn">
                    <span class="me-2"><i class="bi bi-box-arrow-in-right"></i></span>
                    Login
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin.js"></script>
</body>
</html>
