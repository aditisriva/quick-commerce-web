<?php
$pageTitle = 'Settings';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Settings</h1>
        <p class="page-subtitle">Configure store preferences, notifications, and security preferences.</p>
    </div>
</div>

<div class="form-card">
    <div class="row g-4">
        <div class="col-md-6">
            <h5 class="fw-bold mb-3">Store Settings</h5>
            <div class="row g-3">
                <div class="col-12"><label class="form-label">Store Name</label><input type="text" class="form-control" value="QuickCart Fresh"></div>
                <div class="col-12"><label class="form-label">Store Email</label><input type="email" class="form-control" value="hello@quickcartfresh.com"></div>
                <div class="col-12"><label class="form-label">Store Phone</label><input type="text" class="form-control" value="+91 1800 555 212"></div>
            </div>
        </div>
        <div class="col-md-6">
            <h5 class="fw-bold mb-3">Security</h5>
            <div class="row g-3">
                <div class="col-12"><label class="form-label">Two-Factor Authentication</label><select class="form-select"><option>Enabled</option><option>Disabled</option></select></div>
                <div class="col-12"><label class="form-label">Password Policy</label><select class="form-select"><option>Strong</option><option>Standard</option></select></div>
                <div class="col-12"><label class="form-label">Session Timeout</label><input type="text" class="form-control" value="30 minutes"></div>
            </div>
        </div>

        <div class="col-12">
            <h5 class="fw-bold mb-3">Notification Preferences</h5>
            <div class="d-grid gap-2">
                <div class="form-check"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Order notifications</label></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Stock alerts</label></div>
                <div class="form-check"><input class="form-check-input" type="checkbox"><label class="form-check-label">Promotional campaigns</label></div>
            </div>
        </div>

        <div class="col-12 d-flex justify-content-end">
            <button class="btn btn-admin-primary">Save Settings</button>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
