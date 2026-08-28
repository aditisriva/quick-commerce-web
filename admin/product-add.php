<?php
$pageTitle = 'Add Product';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

// Handle POST product add
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Security verification failed.';
    } else {
        $name = sanitizeInput($_POST['name'] ?? '');
        $sku = sanitizeInput($_POST['sku'] ?? '');
        $brand = sanitizeInput($_POST['brand'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $subcategoryId = (int)($_POST['subcategory_id'] ?? 0);
        $status = sanitizeInput($_POST['status'] ?? 'active') === 'Active' ? 'active' : 'inactive';
        $description = sanitizeInput($_POST['description'] ?? '');
        $mrp = (float)($_POST['mrp'] ?? 0);
        $sellingPrice = (float)($_POST['selling_price'] ?? 0);
        $discount = (float)($_POST['discount'] ?? 0);
        $tax = (float)($_POST['tax'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        $minimumStock = (int)($_POST['minimum_stock'] ?? 10);
        $unit = sanitizeInput($_POST['unit'] ?? '');
        $quantity = (float)($_POST['quantity'] ?? 1.00); // map weight/volume to decimal quantity if needed
        $ingredients = sanitizeInput($_POST['ingredients'] ?? '');
        $specifications = sanitizeInput($_POST['specifications'] ?? '');
        $featured = isset($_POST['featured']) ? 1 : 0;

        // Auto slug
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-')) . '-' . time();

        // Validation
        if (empty($name) || empty($sku) || !$categoryId) {
            $errorMsg = 'Product name, SKU, and Category are required.';
        } else {
            // Check SKU uniqueness
            $chk = $pdo->prepare("SELECT id FROM products WHERE sku = ? LIMIT 1");
            $chk->execute([$sku]);
            if ($chk->fetch()) {
                $errorMsg = 'Product SKU must be unique.';
            } else {
                $imageName = null;

                // Image Upload Validation & Handling
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        $imageName = 'prod_' . time() . '.' . $ext;
                        $target = __DIR__ . '/../assets/uploads/products/';
                        if (!is_dir($target)) mkdir($target, 0755, true);
                        move_uploaded_file($_FILES['image']['tmp_name'], $target . $imageName);
                    }
                }

                // Insert product details
                $stmt = $pdo->prepare("
                    INSERT INTO products (
                        category_id, subcategory_id, name, slug, brand, sku, 
                        description, ingredients, specifications, unit, quantity, 
                        mrp, selling_price, discount, tax, stock, minimum_stock, 
                        image, status, featured
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                
                $subVal = $subcategoryId > 0 ? $subcategoryId : null;

                $stmt->execute([
                    $categoryId, $subVal, $name, $slug, $brand, $sku,
                    $description, $ingredients, $specifications, $unit, $quantity,
                    $mrp, $sellingPrice, $discount, $tax, $stock, $minimumStock,
                    $imageName, $status, $featured
                ]);

                $successMsg = 'Product created successfully!';
                header('Location: products.php');
                exit;
            }
        }
    }
}

// Fetch categories & subcategories for dropdowns
$stmtCats = $pdo->query("SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC");
$categories = $stmtCats->fetchAll();

$stmtSubs = $pdo->query("SELECT id, category_id, name FROM subcategories WHERE status = 'active' ORDER BY name ASC");
$subcategories = $stmtSubs->fetchAll();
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

<?php if ($errorMsg): ?>
    <div class="alert alert-danger mb-3"><?php echo htmlspecialchars($errorMsg); ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form-card">
    <?php echo csrfTokenInput(); ?>
    <div class="row g-4">
        <!-- Basic Info -->
        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Basic Information</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Fresh Tomatoes" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" class="form-control" placeholder="e.g. FR-TOM-01" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Brand</label>
                    <input type="text" name="brand" class="form-control" placeholder="e.g. OrganicFarm">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select name="category_id" id="categoryId" class="form-select" required>
                        <option value="" disabled selected>Choose Category...</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Subcategory</label>
                    <select name="subcategory_id" id="subcategoryId" class="form-select">
                        <option value="">No Subcategory</option>
                        <?php foreach ($subcategories as $sub): ?>
                            <option value="<?php echo $sub['id']; ?>" data-category="<?php echo $sub['category_id']; ?>">
                                <?php echo htmlspecialchars($sub['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option>Active</option>
                        <option>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Enter complete details..."></textarea>
                </div>
            </div>
        </div>

        <!-- Product Image -->
        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Product Image</h5>
            <div class="row g-3">
                <div class="col-12">
                    <div class="upload-box" onclick="document.getElementById('productImageFile').click()" style="cursor: pointer; padding: 2rem; border: 2px dashed #ccc; text-align: center; border-radius: 12px;">
                        <i class="bi bi-image fs-2 mb-2 d-block"></i>
                        <span>Upload main image</span>
                        <input type="file" name="image" id="productImageFile" accept="image/*" class="d-none" onchange="previewImage(this)">
                    </div>
                    <div id="imagePreviewContainer" class="mt-2 text-center d-none">
                        <img id="imagePreview" src="" class="img-fluid rounded" style="max-height: 150px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing -->
        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Pricing & Discount</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">MRP (₹)</label>
                    <input type="number" name="mrp" id="mrp" step="0.01" class="form-control" placeholder="0.00" oninput="calculateDiscount()" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Selling Price (₹)</label>
                    <input type="number" name="selling_price" id="selling_price" step="0.01" class="form-control" placeholder="0.00" oninput="calculateDiscount()" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Discount (%)</label>
                    <input type="number" name="discount" id="discount" step="0.01" class="form-control" readonly value="0">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tax (%)</label>
                    <input type="number" name="tax" step="0.01" class="form-control" value="5">
                </div>
            </div>
        </div>

        <!-- Inventory -->
        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Inventory Details</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Initial Stock</label>
                    <input type="number" name="stock" class="form-control" value="0" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Minimum Stock Limit</label>
                    <input type="number" name="minimum_stock" class="form-control" value="10" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Unit of Measure</label>
                    <input type="text" name="unit" class="form-control" placeholder="e.g. kg, litre, pack, pcs" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Volume / Pack Weight Quantity</label>
                    <input type="number" name="quantity" step="0.01" class="form-control" value="1.00" required>
                </div>
            </div>
        </div>

        <!-- Additional Specifications -->
        <div class="col-12">
            <h5 class="fw-bold mb-3">Specifications & Highlights</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Ingredients / Composition</label>
                    <textarea name="ingredients" class="form-control" rows="3" placeholder="If applicable..."></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Product Specifications</label>
                    <textarea name="specifications" class="form-control" rows="3" placeholder="Key highlights, specs..."></textarea>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="featured" id="featuredCheck" value="1">
                        <label class="form-check-label fw-bold" for="featuredCheck">
                            Feature this product on Customer homepage
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 mt-4">
            <button type="submit" class="btn btn-admin-primary">Save Product</button>
        </div>
    </div>
</form>

<script>
// Dynamic subcategory filtering based on selected category
const categorySelect = document.getElementById('categoryId');
const subcategorySelect = document.getElementById('subcategoryId');
const subOptions = Array.from(subcategorySelect.options);

categorySelect.addEventListener('change', function() {
    const selectedCatId = this.value;
    subcategorySelect.innerHTML = '<option value="">No Subcategory</option>';
    
    subOptions.forEach(opt => {
        if (opt.dataset.category === selectedCatId) {
            subcategorySelect.appendChild(opt.cloneNode(true));
        }
    });
});

function calculateDiscount() {
    const mrp = parseFloat(document.getElementById('mrp').value) || 0;
    const price = parseFloat(document.getElementById('selling_price').value) || 0;
    let disc = 0;
    if (mrp > 0 && price > 0 && mrp > price) {
        disc = ((mrp - price) / mrp) * 100;
    }
    document.getElementById('discount').value = disc.toFixed(2);
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreviewContainer').classList.remove('d-none');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'includes/admin-footer.php'; ?>
