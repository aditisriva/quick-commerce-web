<?php
$pageTitle = 'Edit Product';
include '../config/database.php';
include 'includes/admin-header.php';

$successMsg = '';
$errorMsg = '';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    echo '<div class="alert alert-danger m-3">Invalid product ID.</div>';
    include 'includes/admin-footer.php';
    exit;
}

// Fetch existing product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo '<div class="alert alert-danger m-3">Product not found.</div>';
    include 'includes/admin-footer.php';
    exit;
}

// Handle POST product update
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
        $quantity = (float)($_POST['quantity'] ?? 1.00);
        $ingredients = sanitizeInput($_POST['ingredients'] ?? '');
        $specifications = sanitizeInput($_POST['specifications'] ?? '');
        $featured = isset($_POST['featured']) ? 1 : 0;

        // Validation
        if (empty($name) || empty($sku) || !$categoryId) {
            $errorMsg = 'Product name, SKU, and Category are required.';
        } else {
            // Check SKU uniqueness excluding self
            $chk = $pdo->prepare("SELECT id FROM products WHERE sku = ? AND id != ? LIMIT 1");
            $chk->execute([$sku, $id]);
            if ($chk->fetch()) {
                $errorMsg = 'Another product already has this SKU.';
            } else {
                $imageName = $product['image']; // Keep current image

                // Handle Image Replacement
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        // Delete old image file
                        if ($imageName && file_exists(__DIR__ . '/../assets/uploads/products/' . $imageName)) {
                            @unlink(__DIR__ . '/../assets/uploads/products/' . $imageName);
                        }
                        $imageName = 'prod_' . time() . '.' . $ext;
                        $target = __DIR__ . '/../assets/uploads/products/';
                        if (!is_dir($target)) mkdir($target, 0755, true);
                        move_uploaded_file($_FILES['image']['tmp_name'], $target . $imageName);
                    }
                }

                // Update DB
                $subVal = $subcategoryId > 0 ? $subcategoryId : null;
                $upd = $pdo->prepare("
                    UPDATE products 
                    SET category_id = ?, subcategory_id = ?, name = ?, brand = ?, sku = ?, 
                        description = ?, ingredients = ?, specifications = ?, unit = ?, quantity = ?, 
                        mrp = ?, selling_price = ?, discount = ?, tax = ?, stock = ?, minimum_stock = ?, 
                        image = ?, status = ?, featured = ?, updated_at = NOW() 
                    WHERE id = ?
                ");
                $upd->execute([
                    $categoryId, $subVal, $name, $brand, $sku,
                    $description, $ingredients, $specifications, $unit, $quantity,
                    $mrp, $sellingPrice, $discount, $tax, $stock, $minimumStock,
                    $imageName, $status, $featured, $id
                ]);

                // Log inventory change if stock was updated
                if ($stock != $product['stock']) {
                    $diff = $stock - $product['stock'];
                    $added = $diff > 0 ? $diff : 0;
                    $removed = $diff < 0 ? abs($diff) : 0;
                    $adminId = $_SESSION['admin_id'] ?? null;
                    
                    $hist = $pdo->prepare("
                        INSERT INTO inventory_history (product_id, previous_stock, quantity_added, quantity_removed, new_stock, reason, updated_by)
                        VALUES (?, ?, ?, ?, ?, 'Stock updated via product edit screen', ?)
                    ");
                    $hist->execute([$id, $product['stock'], $added, $removed, $stock, $adminId]);
                }

                $successMsg = 'Product updated successfully!';
                
                // Refresh product data
                $stmt->execute([$id]);
                $product = $stmt->fetch();
            }
        }
    }
}

// Fetch categories & subcategories for dropdowns
$stmtCats = $pdo->query("SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC");
$categories = $stmtCats->fetchAll();

$stmtSubs = $pdo->query("SELECT id, category_id, name FROM subcategories WHERE status = 'active' ORDER BY name ASC");
$subcategories = $stmtSubs->fetchAll();

$currentImage = !empty($product['image']) ? '../assets/uploads/products/' . htmlspecialchars($product['image']) : 'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=300&q=80';
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Edit Product</h1>
        <p class="page-subtitle">Update product details and manage current catalog item.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="products.php" class="btn btn-admin-outline">Back</a>
    </div>
</div>

<?php if ($successMsg): ?>
    <div class="alert alert-success alert-dismissible fade show mb-3">
        <?php echo htmlspecialchars($successMsg); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if ($errorMsg): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-3">
        <?php echo htmlspecialchars($errorMsg); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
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
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" class="form-control" value="<?php echo htmlspecialchars($product['sku']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Brand</label>
                    <input type="text" name="brand" class="form-control" value="<?php echo htmlspecialchars($product['brand']); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select name="category_id" id="categoryId" class="form-select" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo $product['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Subcategory</label>
                    <select name="subcategory_id" id="subcategoryId" class="form-select">
                        <option value="">No Subcategory</option>
                        <?php foreach ($subcategories as $sub): ?>
                            <option value="<?php echo $sub['id']; ?>" data-category="<?php echo $sub['category_id']; ?>" <?php echo $product['subcategory_id'] == $sub['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($sub['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option <?php echo $product['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option <?php echo $product['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Images -->
        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Product Image</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <img src="<?php echo $currentImage; ?>" class="img-fluid rounded border mb-2" style="max-height: 150px; object-fit: contain;">
                </div>
                <div class="col-12">
                    <label class="form-label">Replace Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this)">
                    <div id="imagePreviewContainer" class="mt-2 text-center d-none">
                        <img id="imagePreview" src="" class="img-fluid rounded" style="max-height: 120px;">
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
                    <input type="number" name="mrp" id="mrp" step="0.01" class="form-control" value="<?php echo $product['mrp']; ?>" oninput="calculateDiscount()" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Selling Price (₹)</label>
                    <input type="number" name="selling_price" id="selling_price" step="0.01" class="form-control" value="<?php echo $product['selling_price']; ?>" oninput="calculateDiscount()" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Discount (%)</label>
                    <input type="number" name="discount" id="discount" step="0.01" class="form-control" readonly value="<?php echo $product['discount']; ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tax (%)</label>
                    <input type="number" name="tax" step="0.01" class="form-control" value="<?php echo $product['tax']; ?>">
                </div>
            </div>
        </div>

        <!-- Inventory -->
        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Inventory Details</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Stock Quantity</label>
                    <input type="number" name="stock" class="form-control" value="<?php echo $product['stock']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Minimum Stock Limit</label>
                    <input type="number" name="minimum_stock" class="form-control" value="<?php echo $product['minimum_stock']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Unit of Measure</label>
                    <input type="text" name="unit" class="form-control" value="<?php echo htmlspecialchars($product['unit']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Volume / Pack Weight Quantity</label>
                    <input type="number" name="quantity" step="0.01" class="form-control" value="<?php echo $product['quantity']; ?>" required>
                </div>
            </div>
        </div>

        <!-- Additional Specifications -->
        <div class="col-12">
            <h5 class="fw-bold mb-3">Specifications & Highlights</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Ingredients / Composition</label>
                    <textarea name="ingredients" class="form-control" rows="3"><?php echo htmlspecialchars($product['ingredients'] ?? ''); ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Product Specifications</label>
                    <textarea name="specifications" class="form-control" rows="3"><?php echo htmlspecialchars($product['specifications'] ?? ''); ?></textarea>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="featured" id="featuredCheck" value="1" <?php echo $product['featured'] ? 'checked' : ''; ?>>
                        <label class="form-check-label fw-bold" for="featuredCheck">
                            Feature this product on Customer homepage
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 mt-4">
            <button type="submit" class="btn btn-admin-primary">Update Product</button>
        </div>
    </div>
</form>

<script>
// Dynamic subcategory filtering based on selected category
const categorySelect = document.getElementById('categoryId');
const subcategorySelect = document.getElementById('subcategoryId');
const subOptions = Array.from(subcategorySelect.options);

function filterSubcategories() {
    const selectedCatId = categorySelect.value;
    subcategorySelect.innerHTML = '<option value="">No Subcategory</option>';
    
    subOptions.forEach(opt => {
        if (opt.dataset.category === selectedCatId) {
            subcategorySelect.appendChild(opt.cloneNode(true));
        }
    });
}

categorySelect.addEventListener('change', filterSubcategories);

// Run filter once on page load to set correct options
filterSubcategories();

// Keep original selected subcategory value
const currentSubId = "<?php echo $product['subcategory_id']; ?>";
if (currentSubId) {
    subcategorySelect.value = currentSubId;
}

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
