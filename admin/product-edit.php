<?php
$pageTitle = 'Edit Product';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Edit Product</h1>
        <p class="page-subtitle">Update product details and manage current catalog item.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="products.php" class="btn btn-admin-outline">Back</a>
        <button class="btn btn-admin-primary">Update Product</button>
    </div>
</div>

<div class="form-card">
    <div class="row g-4">
        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Basic Information</h5>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Product Name</label><input type="text" class="form-control" value="Amul Taaza Milk"></div>
                <div class="col-md-6"><label class="form-label">SKU</label><input type="text" class="form-control" value="AM-MILK-04"></div>
                <div class="col-md-6"><label class="form-label">Brand</label><input type="text" class="form-control" value="Amul"></div>
                <div class="col-md-6"><label class="form-label">Category</label><select class="form-select"><option selected>Dairy</option><option>Fresh Fruits</option></select></div>
                <div class="col-md-6"><label class="form-label">Subcategory</label><select class="form-select"><option selected>Milk & Yogurt</option><option>Fresh Fruits</option></select></div>
                <div class="col-md-6"><label class="form-label">Status</label><select class="form-select"><option selected>Active</option><option>Inactive</option></select></div>
                <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" rows="4">Amul Taaza toned milk offers a wholesome and fresh taste for daily nutrition.</textarea></div>
            </div>
        </div>

        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Existing Images</h5>
            <div class="row g-3">
                <div class="col-md-6"><img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=300&q=80" class="img-fluid rounded"></div>
                <div class="col-md-6"><img src="https://images.unsplash.com/photo-1563636619-e9143da7d7b0?auto=format&fit=crop&w=300&q=80" class="img-fluid rounded"></div>
            </div>
            <div class="mt-3"><button class="btn btn-admin-outline">Replace Image</button></div>
        </div>

        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Pricing</h5>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">MRP</label><input type="text" class="form-control" value="₹79"></div>
                <div class="col-md-6"><label class="form-label">Selling Price</label><input type="text" class="form-control" value="₹65"></div>
                <div class="col-md-6"><label class="form-label">Discount Value</label><input type="text" class="form-control" value="18%"></div>
                <div class="col-md-6"><label class="form-label">Tax</label><input type="text" class="form-control" value="5%"></div>
            </div>
        </div>

        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Inventory</h5>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Stock Quantity</label><input type="number" class="form-control" value="89"></div>
                <div class="col-md-6"><label class="form-label">Minimum Stock</label><input type="number" class="form-control" value="30"></div>
                <div class="col-md-6"><label class="form-label">Unit</label><input type="text" class="form-control" value="litre"></div>
                <div class="col-md-6"><label class="form-label">Weight/Volume</label><input type="text" class="form-control" value="1 Litre"></div>
            </div>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2">
            <button class="btn btn-admin-outline">Delete Image</button>
            <button class="btn btn-admin-primary">Update Product</button>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
