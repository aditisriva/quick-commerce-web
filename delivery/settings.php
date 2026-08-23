<?php
$pageTitle = 'Settings';
include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="form-card">
                <h4 class="fw-bold mb-3">Availability</h4>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="autoAccept" checked>
                    <label class="form-check-label" for="autoAccept">Auto accept nearby missions</label>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="routeAlerts" checked>
                    <label class="form-check-label" for="routeAlerts">Route alerts</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="nightMode">
                    <label class="form-check-label" for="nightMode">Night mode</label>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="form-card">
                <h4 class="fw-bold mb-3">Account preferences</h4>
                <div class="mb-3">
                    <label class="form-label">Preferred language</label>
                    <select class="form-select">
                        <option selected>English</option>
                        <option>Hindi</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Delivery radius</label>
                    <input class="form-control" value="8 km" />
                </div>
                <div>
                    <label class="form-label">Default sound</label>
                    <select class="form-select">
                        <option selected>Gentle tone</option>
                        <option>High alert</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
