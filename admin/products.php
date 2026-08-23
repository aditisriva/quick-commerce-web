<?php
$pageTitle = 'Products';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Products</h1>
        <p class="page-subtitle">Manage catalog items, pricing, and inventory status.</p>
    </div>
    <a href="product-add.php" class="btn btn-admin-primary"><i class="bi bi-plus-lg me-2"></i>Add Product</a>
</div>

<div class="toolbar">
    <div class="col-md-4 px-0"><input type="text" class="search-box" placeholder="Search products..."></div>
    <div class="col-md-2 px-0"><select class="form-select filter-box"><option>Category</option><option>Fruits & Vegetables</option><option>Dairy</option></select></div>
    <div class="col-md-2 px-0"><select class="form-select filter-box"><option>Stock</option><option>In Stock</option><option>Low Stock</option></select></div>
    <div class="col-md-2 px-0"><select class="form-select filter-box"><option>Status</option><option>Active</option><option>Inactive</option></select></div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Brand</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=120&q=80" class="product-thumb" alt="Milk"></td>
                    <td>Amul Taaza Milk</td>
                    <td>Dairy</td>
                    <td>Amul</td>
                    <td>₹65</td>
                    <td>89</td>
                    <td><span class="badge-status badge-success">Active</span></td>
                    <td><div class="d-flex gap-2"><a href="product-edit.php" class="icon-btn"><i class="bi bi-pencil"></i></a><button class="icon-btn"><i class="bi bi-trash"></i></button></div></td>
                </tr>
                <tr>
                    <td><img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=120&q=80" class="product-thumb" alt="Atta"></td>
                    <td>Aashirvaad Atta</td>
                    <td>Grains</td>
                    <td>Aashirvaad</td>
                    <td>₹249</td>
                    <td>64</td>
                    <td><span class="badge-status badge-success">Active</span></td>
                    <td><div class="d-flex gap-2"><a href="product-edit.php" class="icon-btn"><i class="bi bi-pencil"></i></a><button class="icon-btn"><i class="bi bi-trash"></i></button></div></td>
                </tr>
                <tr>
                    <td><img src="https://images.unsplash.com/photo-1588712936301-1c48d12b2e15?auto=format&fit=crop&w=120&q=80" class="product-thumb" alt="Chips"></td>
                    <td>Lay's Classic Chips</td>
                    <td>Snacks</td>
                    <td>Lay's</td>
                    <td>₹60</td>
                    <td>17</td>
                    <td><span class="badge-status badge-warning">Low</span></td>
                    <td><div class="d-flex gap-2"><a href="product-edit.php" class="icon-btn"><i class="bi bi-pencil"></i></a><button class="icon-btn"><i class="bi bi-trash"></i></button></div></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
