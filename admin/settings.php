<?php
$pageTitle = 'Store Settings';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Helper: get setting value
function getSetting($pdo, $key) {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ? LIMIT 1");
    $stmt->execute([$key]);
    return $stmt->fetchColumn() ?: '';
}

// Helper: update setting value
function setSetting($pdo, $key, $value) {
    $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?, updated_at = NOW()");
    $stmt->execute([$key, $value, $value]);
}

// Load all current settings
$settings = [
    'store_name'       => getSetting($pdo, 'store_name'),
    'store_email'      => getSetting($pdo, 'store_email'),
    'store_phone'      => getSetting($pdo, 'store_phone'),
    'store_address'    => getSetting($pdo, 'store_address'),
    'currency'         => getSetting($pdo, 'currency') ?: '₹',
    'delivery_fee'     => getSetting($pdo, 'delivery_fee') ?: '40',
    'free_delivery_min'=> getSetting($pdo, 'free_delivery_min') ?: '500',
    'min_order'        => getSetting($pdo, 'min_order') ?: '100',
    'tax_rate'         => getSetting($pdo, 'tax_rate') ?: '5',
    'maintenance_mode' => getSetting($pdo, 'maintenance_mode') ?: '0',
    'cod_enabled'      => getSetting($pdo, 'cod_enabled') ?: '1',
    'razorpay_enabled' => getSetting($pdo, 'razorpay_enabled') ?: '0',
    'support_email'    => getSetting($pdo, 'support_email'),
    'support_phone'    => getSetting($pdo, 'support_phone'),
    'facebook_url'     => getSetting($pdo, 'facebook_url'),
    'instagram_url'    => getSetting($pdo, 'instagram_url'),
];

// Handle POST: Save Settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $group = $_POST['group'] ?? '';

        if ($group === 'store') {
            setSetting($pdo, 'store_name', sanitizeInput($_POST['store_name'] ?? ''));
            setSetting($pdo, 'store_email', sanitizeInput($_POST['store_email'] ?? ''));
            setSetting($pdo, 'store_phone', sanitizeInput($_POST['store_phone'] ?? ''));
            setSetting($pdo, 'store_address', sanitizeInput($_POST['store_address'] ?? ''));
            setSetting($pdo, 'support_email', sanitizeInput($_POST['support_email'] ?? ''));
            setSetting($pdo, 'support_phone', sanitizeInput($_POST['support_phone'] ?? ''));
        } elseif ($group === 'commerce') {
            setSetting($pdo, 'currency', sanitizeInput($_POST['currency'] ?? '₹'));
            setSetting($pdo, 'delivery_fee', (float)($_POST['delivery_fee'] ?? 40));
            setSetting($pdo, 'free_delivery_min', (float)($_POST['free_delivery_min'] ?? 500));
            setSetting($pdo, 'min_order', (float)($_POST['min_order'] ?? 100));
            setSetting($pdo, 'tax_rate', (float)($_POST['tax_rate'] ?? 5));
        } elseif ($group === 'features') {
            setSetting($pdo, 'maintenance_mode', isset($_POST['maintenance_mode']) ? '1' : '0');
            setSetting($pdo, 'cod_enabled', isset($_POST['cod_enabled']) ? '1' : '0');
            setSetting($pdo, 'razorpay_enabled', isset($_POST['razorpay_enabled']) ? '1' : '0');
        } elseif ($group === 'social') {
            setSetting($pdo, 'facebook_url', sanitizeInput($_POST['facebook_url'] ?? ''));
            setSetting($pdo, 'instagram_url', sanitizeInput($_POST['instagram_url'] ?? ''));
        }

        $successMsg = 'Settings saved successfully!';

        // Refresh settings
        foreach (array_keys($settings) as $key) {
            $settings[$key] = getSetting($pdo, $key);
        }
    }
}
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Store Settings</h1>
        <p class="page-subtitle">Configure global platform behaviour, delivery rules, and preferences.</p>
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
    <!-- Store Information -->
    <div class="col-12">
        <div class="panel-card">
            <div class="section-heading mb-3"><h3>Store Information</h3></div>
            <form method="post">
                <?php echo csrfTokenInput(); ?>
                <input type="hidden" name="group" value="store">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Store Name</label>
                        <input type="text" name="store_name" class="form-control" value="<?php echo htmlspecialchars($settings['store_name']); ?>" placeholder="Quick Commerce">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Store Email</label>
                        <input type="email" name="store_email" class="form-control" value="<?php echo htmlspecialchars($settings['store_email']); ?>" placeholder="store@example.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Store Phone</label>
                        <input type="text" name="store_phone" class="form-control" value="<?php echo htmlspecialchars($settings['store_phone']); ?>" placeholder="+91 99999 00000">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Support Email</label>
                        <input type="email" name="support_email" class="form-control" value="<?php echo htmlspecialchars($settings['support_email']); ?>" placeholder="support@example.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Support Phone</label>
                        <input type="text" name="support_phone" class="form-control" value="<?php echo htmlspecialchars($settings['support_phone']); ?>" placeholder="+91 99999 00001">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Store Address</label>
                        <input type="text" name="store_address" class="form-control" value="<?php echo htmlspecialchars($settings['store_address']); ?>" placeholder="123 Commerce Lane, New Delhi">
                    </div>
                </div>
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-admin-primary">Save Store Info</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Commerce Rules -->
    <div class="col-lg-6">
        <div class="panel-card">
            <div class="section-heading mb-3"><h3>Commerce & Delivery Rules</h3></div>
            <form method="post">
                <?php echo csrfTokenInput(); ?>
                <input type="hidden" name="group" value="commerce">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Currency Symbol</label>
                        <input type="text" name="currency" class="form-control" value="<?php echo htmlspecialchars($settings['currency']); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Default Delivery Fee (₹)</label>
                        <input type="number" step="0.01" name="delivery_fee" class="form-control" value="<?php echo htmlspecialchars($settings['delivery_fee']); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Free Delivery Threshold (₹)</label>
                        <input type="number" step="0.01" name="free_delivery_min" class="form-control" value="<?php echo htmlspecialchars($settings['free_delivery_min']); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Minimum Order Amount (₹)</label>
                        <input type="number" step="0.01" name="min_order" class="form-control" value="<?php echo htmlspecialchars($settings['min_order']); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Default Tax Rate (%)</label>
                        <input type="number" step="0.01" name="tax_rate" class="form-control" value="<?php echo htmlspecialchars($settings['tax_rate']); ?>">
                    </div>
                </div>
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-admin-primary">Save Commerce Rules</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Feature Flags & Payment Modes -->
    <div class="col-lg-6">
        <div class="panel-card">
            <div class="section-heading mb-3"><h3>Features & Payment</h3></div>
            <form method="post">
                <?php echo csrfTokenInput(); ?>
                <input type="hidden" name="group" value="features">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="maintenance_mode" id="maintenanceMode" <?php echo $settings['maintenance_mode'] == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="maintenanceMode"><strong>Maintenance Mode</strong> — Site will show a maintenance message to all users</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="cod_enabled" id="codEnabled" <?php echo $settings['cod_enabled'] == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="codEnabled"><strong>Cash on Delivery (COD)</strong> — Allow customers to pay on delivery</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="razorpay_enabled" id="razorpayEnabled" <?php echo $settings['razorpay_enabled'] == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="razorpayEnabled"><strong>Razorpay Gateway</strong> — Enable online UPI / Card payments</label>
                        </div>
                    </div>
                </div>
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-admin-primary">Save Features</button>
                </div>
            </form>
        </div>

        <div class="panel-card mt-3">
            <div class="section-heading mb-3"><h3>Social Media Links</h3></div>
            <form method="post">
                <?php echo csrfTokenInput(); ?>
                <input type="hidden" name="group" value="social">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label"><i class="bi bi-facebook me-1 text-primary"></i>Facebook URL</label>
                        <input type="url" name="facebook_url" class="form-control" value="<?php echo htmlspecialchars($settings['facebook_url']); ?>" placeholder="https://facebook.com/...">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"><i class="bi bi-instagram me-1 text-danger"></i>Instagram URL</label>
                        <input type="url" name="instagram_url" class="form-control" value="<?php echo htmlspecialchars($settings['instagram_url']); ?>" placeholder="https://instagram.com/...">
                    </div>
                </div>
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-admin-primary">Save Social Links</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
