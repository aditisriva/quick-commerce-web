<?php
$pageTitle = 'Addresses | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="container py-4">
    <div class="page-hero">
        <div class="breadcrumb">Profile / Saved Addresses</div>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 class="section-title mb-1">Saved addresses</h1>
                <div class="section-subtitle mb-0">Manage delivery locations for your orders</div>
            </div>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAddressModal">Add New Address</button>
        </div>
    </div>

    <div class="row g-4">
        <?php foreach ($addresses as $address): ?>
            <div class="col-lg-4 col-md-6">
                <div class="address-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="fw-bold"><?php echo $address['title']; ?></div>
                        <?php if ($address['default']): ?>
                            <span class="badge bg-success-subtle text-success">Default</span>
                        <?php endif; ?>
                    </div>
                    <div class="mb-2"><strong><?php echo $address['name']; ?></strong></div>
                    <p class="text-muted mb-2"><?php echo $address['address']; ?></p>
                    <div class="text-muted mb-3"><?php echo $address['phone']; ?></div>
                    <div class="address-card-actions">
                        <button class="btn btn-sm btn-outline-success" type="button">Edit</button>
                        <button class="btn btn-sm btn-outline-secondary" type="button">Delete</button>
                        <button class="btn btn-sm btn-light" type="button">Set as default</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="modal fade" id="addAddressModal" tabindex="-1" aria-labelledby="addAddressLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAddressLabel">Add New Address</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="row g-3">
                    <div class="col-md-6"><label class="form-label">Full name</label><input type="text" class="form-control" placeholder="Enter full name"></div>
                    <div class="col-md-6"><label class="form-label">Phone</label><input type="tel" class="form-control" placeholder="Phone number"></div>
                    <div class="col-12"><label class="form-label">House / Flat</label><input type="text" class="form-control" placeholder="House / Flat / Building"></div>
                    <div class="col-12"><label class="form-label">Street</label><input type="text" class="form-control" placeholder="Street / Road / Nearby landmark"></div>
                    <div class="col-md-6"><label class="form-label">Area</label><input type="text" class="form-control" placeholder="Area"></div>
                    <div class="col-md-6"><label class="form-label">City</label><input type="text" class="form-control" placeholder="City"></div>
                    <div class="col-md-6"><label class="form-label">State</label><input type="text" class="form-control" placeholder="State"></div>
                    <div class="col-md-6"><label class="form-label">Pincode</label><input type="text" class="form-control" placeholder="Pincode"></div>
                    <div class="col-md-6"><label class="form-label">Address type</label><select class="form-select"><option>Home</option><option>Work</option><option>Other</option></select></div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="setDefaultAddress">
                            <label class="form-check-label" for="setDefaultAddress">Set as default</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success">Save Address</button>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
