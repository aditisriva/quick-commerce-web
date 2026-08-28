<?php
$pageTitle = 'Settings';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
startSession();
requireDeliveryBoyLogin();
include __DIR__ . '/includes/data.php';

$deliveryBoyId = $_SESSION['delivery_boy_id'];
$successMsg    = '';
$errorMsg      = '';

// Ensure settings table exists
$pdo->exec("
CREATE TABLE IF NOT EXISTS delivery_boy_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    delivery_boy_id INT NOT NULL UNIQUE,
    auto_accept BOOLEAN DEFAULT TRUE,
    route_alerts BOOLEAN DEFAULT TRUE,
    night_mode BOOLEAN DEFAULT FALSE,
    sound VARCHAR(50) DEFAULT 'gentle',
    language VARCHAR(20) DEFAULT 'en',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (delivery_boy_id) REFERENCES delivery_boys(id) ON DELETE CASCADE
)");

// Handle Settings Update POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed. Please try again.';
    } else {
        $autoAccept  = isset($_POST['auto_accept']) ? 1 : 0;
        $routeAlerts = isset($_POST['route_alerts']) ? 1 : 0;
        $nightMode   = isset($_POST['night_mode']) ? 1 : 0;
        $sound       = sanitizeInput($_POST['sound'] ?? 'gentle');
        $language    = sanitizeInput($_POST['language'] ?? 'en');

        $stmt = $pdo->prepare(
            'INSERT INTO delivery_boy_settings (delivery_boy_id, auto_accept, route_alerts, night_mode, sound, language)
             VALUES (?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE 
                auto_accept = VALUES(auto_accept),
                route_alerts = VALUES(route_alerts),
                night_mode = VALUES(night_mode),
                sound = VALUES(sound),
                language = VALUES(language)'
        );
        $stmt->execute([$deliveryBoyId, $autoAccept, $routeAlerts, $nightMode, $sound, $language]);
        $successMsg = 'Settings saved successfully!';
    }
}

$settings = getDeliveryBoySettings();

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

    <form method="post">
        <?php echo csrfTokenInput(); ?>
        <div class="row g-3">
            <div class="col-lg-6">
                <div class="form-card">
                    <h4 class="fw-bold mb-3">Availability & Alerts</h4>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="autoAccept" name="auto_accept" value="1" <?php echo !empty($settings['auto_accept']) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="autoAccept">Auto accept nearby missions</label>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="routeAlerts" name="route_alerts" value="1" <?php echo !empty($settings['route_alerts']) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="routeAlerts">Route alerts & audio cues</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="nightMode" name="night_mode" value="1" <?php echo !empty($settings['night_mode']) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="nightMode">Night mode UI theme</label>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="form-card">
                    <h4 class="fw-bold mb-3">Account Preferences</h4>
                    <div class="mb-3">
                        <label class="form-label" for="prefLang">Preferred language</label>
                        <select class="form-select" id="prefLang" name="language">
                            <option value="en" <?php echo ($settings['language'] ?? 'en') === 'en' ? 'selected' : ''; ?>>English</option>
                            <option value="hi" <?php echo ($settings['language'] ?? 'en') === 'hi' ? 'selected' : ''; ?>>Hindi</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="prefSound">Notification Sound</label>
                        <select class="form-select" id="prefSound" name="sound">
                            <option value="gentle" <?php echo ($settings['sound'] ?? 'gentle') === 'gentle' ? 'selected' : ''; ?>>Gentle tone</option>
                            <option value="high" <?php echo ($settings['sound'] ?? 'gentle') === 'high' ? 'selected' : ''; ?>>High alert</option>
                            <option value="vibrate" <?php echo ($settings['sound'] ?? 'gentle') === 'vibrate' ? 'selected' : ''; ?>>Vibration only</option>
                        </select>
                    </div>
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-delivery-primary px-4">Save Preferences</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
