<?php
$pageTitle = 'Sub Categories';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Sub Categories</h1>
        <p class="page-subtitle">Segment categories into specific product groups.</p>
    </div>
    <button class="btn btn-admin-primary" data-bs-toggle="modal" data-bs-target="#addSubCategoryModal">
        <i class="bi bi-plus-lg me-2"></i>Add Subcategory
    </button>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Subcategory</th>
                    <th>Parent Category</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><img src="https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&w=120&q=80" class="product-thumb" alt="Apples"></td>
                    <td>Fresh Fruits</td>
                    <td>Fruits & Vegetables</td>
                    <td>72</td>
                    <td><span class="badge-status badge-success">Active</span></td>
                    <td>12 Jan 2026</td>
                    <td><button class="icon-btn"><i class="bi bi-pencil"></i></button></td>
                </tr>
                <tr>
                    <td><img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=120&q=80" class="product-thumb" alt="Milk"></td>
                    <td>Milk & Yogurt</td>
                    <td>Dairy & Bread</td>
                    <td>49</td>
                    <td><span class="badge-status badge-success">Active</span></td>
                    <td>13 Jan 2026</td>
                    <td><button class="icon-btn"><i class="bi bi-pencil"></i></button></td>
                </tr>
                <tr>
                    <td><img src="https://images.unsplash.com/photo-1588712936301-1c48d12b2e15?auto=format&fit=crop&w=120&q=80" class="product-thumb" alt="Chips"></td>
                    <td>Chips & Savory</td>
                    <td>Snacks</td>
                    <td>32</td>
                    <td><span class="badge-status badge-secondary">Inactive</span></td>
                    <td>08 Apr 2026</td>
                    <td><button class="icon-btn"><i class="bi bi-pencil"></i></button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addSubCategoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Subcategory</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Subcategory Name</label>
                <input type="text" class="form-control" value="Fresh Fruits">
            </div>
            <div class="col-md-6">
                <label class="form-label">Parent Category</label>
                <select class="form-select">
                    <option>Fruits & Vegetables</option>
                    <option>Dairy & Bread</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Image</label>
                <input type="file" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea rows="4" class="form-control">Fresh fruit selection for seasonal deals.</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select class="form-select">
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-admin-primary">Save Subcategory</button>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
