<?php
$pageTitle = 'Add Product';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Add Product</h1>
        <p class="page-subtitle">Create a new product listing for the store catalog.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="products.php" class="btn btn-admin-outline">Cancel</a>
    </div>
</div>

<div class="form-card">
    <div class="row g-4">
        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Basic Information</h5>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Product Name</label><input type="text" class="form-control" value="Fresh Tomatoes"></div>
                <div class="col-md-6"><label class="form-label">SKU</label><input type="text" class="form-control" value="FR-TOM-001"></div>
                <div class="col-md-6"><label class="form-label">Brand</label><input type="text" class="form-control" value="FarmFresh"></div>
                <div class="col-md-6"><label class="form-label">Category</label><select class="form-select"><option>Fruits & Vegetables</option><option>Dairy</option><option>Snacks</option></select></div>
                <div class="col-md-6"><label class="form-label">Subcategory</label><select class="form-select"><option>Fresh Vegetables</option><option>Fresh Fruits</option></select></div>
                <div class="col-md-6"><label class="form-label">Status</label><select class="form-select"><option>Active</option><option>Inactive</option><option>Featured</option></select></div>
                <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" rows="4">Premium quality tomatoes sourced from local farms for fresh everyday use.</textarea></div>
            </div>
        </div>

        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Product Images</h5>
            <div class="row g-3">
                <div class="col-12"><div class="upload-box">Main image upload</div></div>
                <div class="col-12"><div class="upload-box">Multiple image upload</div></div>
            </div>
        </div>

        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Pricing</h5>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">MRP</label><input type="text" class="form-control" value="₹95"></div>
                <div class="col-md-6"><label class="form-label">Selling Price</label><input type="text" class="form-control" value="₹72"></div>
                <div class="col-md-6"><label class="form-label">Discount Type</label><select class="form-select"><option>Percentage</option><option>Fixed</option></select></div>
                <div class="col-md-6"><label class="form-label">Discount Value</label><input type="text" class="form-control" value="24%"></div>
                <div class="col-md-6"><label class="form-label">Tax</label><input type="text" class="form-control" value="5%"></div>
            </div>
        </div>

        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Inventory</h5>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Stock Quantity</label><input type="number" class="form-control" value="80"></div>
                <div class="col-md-6"><label class="form-label">Minimum Stock</label><input type="number" class="form-control" value="20"></div>
                <div class="col-md-6"><label class="form-label">Unit</label><input type="text" class="form-control" value="kg"></div>
                <div class="col-md-6"><label class="form-label">Weight/Volume</label><input type="text" class="form-control" value="1 kg"></div>
            </div>
        </div>

        <div class="col-12">
            <h5 class="fw-bold mb-3">Product Information</h5>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Ingredients</label><textarea class="form-control" rows="3">Organic tomatoes, packed fresh.</textarea></div>
                <div class="col-md-6"><label class="form-label">Specifications</label><textarea class="form-control" rows="3">Country of origin: India, Grade A, handpicked.</textarea></div>
                <div class="col-md-12"><label class="form-label">Tags</label><input type="text" class="form-control" value="fresh, seasonal, organic"></div>
            </div>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2">
            <button class="btn btn-admin-outline">Save & Add Another</button>
            <button class="btn btn-admin-primary">Save Product</button>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
