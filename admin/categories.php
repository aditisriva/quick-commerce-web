<?php
$pageTitle = 'Categories';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Categories</h1>
        <p class="page-subtitle">Manage product categories and groupings.</p>
    </div>
    <button class="btn btn-admin-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="bi bi-plus-lg me-2"></i>Add Category
    </button>
</div>

<div class="toolbar">
    <div class="col-md-5 px-0">
        <input type="text" class="search-box" placeholder="Search categories...">
    </div>
    <div class="col-md-3 px-0">
        <select class="form-select filter-box">
            <option>Status: All</option>
            <option>Active</option>
            <option>Inactive</option>
        </select>
    </div>
    <div class="col-md-2 px-0">
        <select class="form-select filter-box">
            <option>Newest</option>
            <option>Oldest</option>
            <option>A-Z</option>
        </select>
    </div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Category Name</th>
                    <th>Slug</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=120&q=80" class="product-thumb" alt="Fruits"></td>
                    <td>Fruits & Vegetables</td>
                    <td>fruits-vegetables</td>
                    <td>218</td>
                    <td><span class="badge-status badge-success">Active</span></td>
                    <td>12 Jan 2026</td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="icon-btn" title="Edit"><i class="bi bi-pencil"></i></button>
                            <button class="icon-btn" title="Delete"><i class="bi bi-trash"></i></button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td><img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=120&q=80" class="product-thumb" alt="Dairy"></td>
                    <td>Dairy & Bread</td>
                    <td>dairy-bread</td>
                    <td>146</td>
                    <td><span class="badge-status badge-success">Active</span></td>
                    <td>15 Jan 2026</td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="icon-btn" title="Edit"><i class="bi bi-pencil"></i></button>
                            <button class="icon-btn" title="Delete"><i class="bi bi-trash"></i></button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td><img src="https://images.unsplash.com/photo-1588712936301-1c48d12b2e15?auto=format&fit=crop&w=120&q=80" class="product-thumb" alt="Snacks"></td>
                    <td>Snacks</td>
                    <td>snacks</td>
                    <td>91</td>
                    <td><span class="badge-status badge-secondary">Inactive</span></td>
                    <td>22 Mar 2026</td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="icon-btn" title="Edit"><i class="bi bi-pencil"></i></button>
                            <button class="icon-btn" title="Delete"><i class="bi bi-trash"></i></button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addCategoryModalLabel">Add Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Category Name</label>
                <input type="text" class="form-control" value="Fresh Vegetables">
            </div>
            <div class="col-md-6">
                <label class="form-label">Display Order</label>
                <input type="number" class="form-control" value="1">
            </div>
            <div class="col-12">
                <label class="form-label">Category Image</label>
                <input type="file" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea class="form-control" rows="4">Fresh seasonal fruits, vegetables and herbs delivered daily.</textarea>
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
        <button type="button" class="btn btn-admin-primary">Save Category</button>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
