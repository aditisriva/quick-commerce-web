<?php
$pageTitle = 'Profile';
include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card-delivery p-3 p-md-4 text-center">
                <img src="<?php echo $profileData['avatar']; ?>" alt="Profile photo" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover;">
                <h3 class="fw-bold mb-1"><?php echo $profileData['name']; ?></h3>
                <div class="text-muted mb-3"><?php echo $profileData['employee_id']; ?></div>
                <span class="online-pill"><span class="status-dot"></span> <?php echo $profileData['status']; ?></span>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-delivery p-3 p-md-4">
                <div class="card-header">
                    <h3>Partner details</h3>
                    <button class="btn-delivery-outline btn btn-sm">Edit</button>
                </div>
                <div class="row g-3">
                    <div class="col-md-6"><div class="info-box"><small>Email</small><strong><?php echo $profileData['email']; ?></strong></div></div>
                    <div class="col-md-6"><div class="info-box"><small>Phone</small><strong><?php echo $profileData['phone']; ?></strong></div></div>
                    <div class="col-md-6"><div class="info-box"><small>Vehicle type</small><strong><?php echo $profileData['vehicle_type']; ?></strong></div></div>
                    <div class="col-md-6"><div class="info-box"><small>Vehicle number</small><strong><?php echo $profileData['vehicle_number']; ?></strong></div></div>
                    <div class="col-md-6"><div class="info-box"><small>License</small><strong><?php echo $profileData['license_number']; ?></strong></div></div>
                    <div class="col-md-6"><div class="info-box"><small>Join date</small><strong><?php echo $profileData['join_date']; ?></strong></div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
