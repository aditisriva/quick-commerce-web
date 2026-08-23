<?php
$pageTitle = 'Profile';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Profile</h1>
        <p class="page-subtitle">Manage your store administrator account and settings.</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="panel-card text-center">
            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80" class="avatar-lg mb-3" alt="Admin Profile">
            <h4>Alex Morgan</h4>
            <p class="text-muted">Super Admin</p>
            <button class="btn btn-admin-primary btn-sm">Edit Profile</button>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="form-card">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" class="form-control" value="Alex Morgan"></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" value="alex@quickcart.com"></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input type="text" class="form-control" value="+91 98765 43210"></div>
                <div class="col-md-6"><label class="form-label">Role</label><input type="text" class="form-control" value="Super Admin"></div>
                <div class="col-12"><label class="form-label">Address</label><textarea class="form-control" rows="4">Sector 62, Noida, Uttar Pradesh</textarea></div>
                <div class="col-12 d-flex justify-content-end">
                    <button class="btn btn-admin-primary">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
