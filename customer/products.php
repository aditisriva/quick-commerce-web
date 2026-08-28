<?php
$pageTitle = 'Products | QuickCart';
require '../config/database.php';
require '../config/auth.php';
require 'includes/header.php';

$page = max(1, (int) ($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;
$search = trim((string) ($_GET['search'] ?? ''));
$categoryId = (int) ($_GET['category_id'] ?? 0);
$subcategoryId = (int) ($_GET['subcategory_id'] ?? 0);
$minDiscount = max(0, (float) ($_GET['min_discount'] ?? 0));
$minPrice = max(0, (float) ($_GET['min_price'] ?? 0));
$maxPrice = max(0, (float) ($_GET['max_price'] ?? 0));
$sort = $_GET['sort'] ?? 'latest';

$where = ["p.status = 'active'"];
$params = [];
if ($search !== '') {
    $where[] = '(p.name LIKE :search OR p.brand LIKE :search OR p.description LIKE :search OR c.name LIKE :search OR s.name LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
if ($categoryId > 0) {
    $where[] = 'p.category_id = :category_id';
    $params['category_id'] = $categoryId;
}
if ($subcategoryId > 0) {
    $where[] = 'p.subcategory_id = :subcategory_id';
    $params['subcategory_id'] = $subcategoryId;
}
if ($minDiscount > 0) {
    $where[] = 'p.discount >= :min_discount';
    $params['min_discount'] = $minDiscount;
}
if ($minPrice > 0) {
    $where[] = 'p.selling_price >= :min_price';
    $params['min_price'] = $minPrice;
}
if ($maxPrice > 0) {
    $where[] = 'p.selling_price <= :max_price';
    $params['max_price'] = $maxPrice;
}
$orderBy = $sort === 'price_low' ? 'p.selling_price ASC' : ($sort === 'price_high' ? 'p.selling_price DESC' : ($sort === 'discount' ? 'p.discount DESC' : 'p.created_at DESC'));
$products = [];
$categories = [];
$total = 0;
try {
    $filterSql = implode(' AND ', $where);
    $count = $pdo->prepare("SELECT COUNT(*) FROM products p LEFT JOIN categories c ON c.id = p.category_id LEFT JOIN subcategories s ON s.id = p.subcategory_id WHERE $filterSql");
    $count->execute($params);
    $total = (int) $count->fetchColumn();
    $query = $pdo->prepare("SELECT p.id, p.name, p.brand, p.mrp, p.selling_price, p.discount, p.image, p.stock FROM products p LEFT JOIN categories c ON c.id = p.category_id LEFT JOIN subcategories s ON s.id = p.subcategory_id WHERE $filterSql ORDER BY $orderBy LIMIT :limit OFFSET :offset");
    foreach ($params as $key => $value) {
        $query->bindValue(':' . $key, $value);
    }
    $query->bindValue(':limit', $limit, PDO::PARAM_INT);
    $query->bindValue(':offset', $offset, PDO::PARAM_INT);
    $query->execute();
    $products = $query->fetchAll();
    $categories = $pdo->query("SELECT id, name FROM categories WHERE status = 'active' ORDER BY display_order, name")->fetchAll();
} catch (PDOException $exception) {
    error_log('Product listing error: ' . $exception->getMessage());
}
$totalPages = max(1, (int) ceil($total / $limit));
?>

<div class="container py-4">
    <div class="page-hero mb-4">
        <div class="breadcrumb">Home / Products</div>
        <h1 class="section-title mb-1">Fresh groceries & daily essentials</h1>
        <div class="section-subtitle mb-0">Showing <?php echo count($products); ?> of <?php echo $total; ?> products</div>
    </div>
    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="content-panel filter-sidebar">
                <h6>Filters</h6>
                <form method="get">
                    <div class="mb-3"><label class="form-label" for="search">Search</label><input class="form-control" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>"></div>
                    <div class="mb-3"><label class="form-label" for="category_id">Category</label><select class="form-select" id="category_id" name="category_id"><option value="0">All categories</option><?php foreach ($categories as $category): ?><option value="<?php echo (int) $category['id']; ?>" <?php echo $categoryId === (int) $category['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($category['name']); ?></option><?php endforeach; ?></select></div>
                    <div class="row g-2 mb-3"><div class="col-6"><input class="form-control" type="number" min="0" name="min_price" placeholder="Min" value="<?php echo $minPrice ?: ''; ?>"></div><div class="col-6"><input class="form-control" type="number" min="0" name="max_price" placeholder="Max" value="<?php echo $maxPrice ?: ''; ?>"></div></div>
                    <div class="mb-3"><label class="form-label" for="min_discount">Minimum discount (%)</label><input class="form-control" id="min_discount" type="number" min="0" name="min_discount" value="<?php echo $minDiscount ?: ''; ?>"></div>
                    <div class="mb-3"><label class="form-label" for="sort">Sort</label><select class="form-select" id="sort" name="sort"><option value="latest">Latest</option><option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: low to high</option><option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: high to low</option><option value="discount" <?php echo $sort === 'discount' ? 'selected' : ''; ?>>Discount</option></select></div>
                    <button class="btn btn-success w-100" type="submit">Apply filters</button>
                </form>
            </div>
        </aside>
        <main class="col-lg-9">
            <?php if ($products): ?><div class="row g-4"><?php foreach ($products as $product): ?><div class="col-md-6 col-xl-4"><div class="product-card"><div class="product-image-wrap"><img src="<?php echo htmlspecialchars($product['image'] ?: 'https://via.placeholder.com/300'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>"></div><div class="product-card-body"><div class="meta-row"><span><?php echo htmlspecialchars($product['brand'] ?? ''); ?></span></div><h5><a class="text-dark" href="product-details.php?id=<?php echo (int) $product['id']; ?>"><?php echo htmlspecialchars($product['name']); ?></a></h5><div class="price-row"><span class="mrp">₹<?php echo number_format((float) $product['mrp'], 2); ?></span><span class="price">₹<?php echo number_format((float) $product['selling_price'], 2); ?></span><span class="discount-pill"><?php echo (int) $product['discount']; ?>% off</span></div><?php if ((int) $product['stock'] > 0): ?><button class="btn btn-success w-100 mt-2" type="button" data-add-cart="<?php echo (int) $product['id']; ?>">Add to cart</button><?php else: ?><button class="btn btn-secondary w-100 mt-2" type="button" disabled>Out of stock</button><?php endif; ?></div></div></div><?php endforeach; ?></div><?php if ($totalPages > 1): ?><nav class="mt-4" aria-label="Product pages"><ul class="pagination"><?php for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++): ?><li class="page-item <?php echo $pageNumber === $page ? 'active' : ''; ?>"><a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $pageNumber])); ?>"><?php echo $pageNumber; ?></a></li><?php endfor; ?></ul></nav><?php endif; ?><?php else: ?><div class="alert alert-info">No products found.</div><?php endif; ?>
        </main>
    </div>
</div>
<?php require 'includes/footer.php'; ?>