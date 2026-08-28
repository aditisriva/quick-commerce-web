<?php
$pageTitle = 'Dashboard';
include '../config/database.php';
include 'includes/admin-header.php';

// ----------------------------------------------------
// FETCH REAL STATISTICS VIA PDO AGGREGATIONS
// ----------------------------------------------------

// 1. Total Revenue (Paid or Delivered orders)
$stmt = $pdo->query("SELECT SUM(total) FROM orders WHERE payment_status = 'paid' OR order_status = 'delivered'");
$totalRevenue = (float)$stmt->fetchColumn();

// 2. Total Orders
$stmt = $pdo->query("SELECT COUNT(*) FROM orders");
$totalOrders = (int)$stmt->fetchColumn();

// 3. Total Customers
$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$totalCustomers = (int)$stmt->fetchColumn();

// 4. Total Products
$stmt = $pdo->query("SELECT COUNT(*) FROM products");
$totalProducts = (int)$stmt->fetchColumn();

// 5. Pending Orders
$stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'pending'");
$pendingOrders = (int)$stmt->fetchColumn();

// 6. Completed Orders (Delivered)
$stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'delivered'");
$completedOrders = (int)$stmt->fetchColumn();

// 7. Low Stock Count
$stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE stock <= minimum_stock");
$lowStockCount = (int)$stmt->fetchColumn();

// 8. Active/Online Delivery Boys
$stmt = $pdo->query("SELECT COUNT(*) FROM delivery_boys WHERE status = 'active' AND availability IN ('online', 'busy')");
$activeDeliveryBoys = (int)$stmt->fetchColumn();

// 9. Recent Orders (limit 5)
$stmt = $pdo->query("
    SELECT o.id, o.order_number, o.total, o.order_status, o.created_at, u.name AS customer_name 
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC LIMIT 5
");
$recentOrders = $stmt->fetchAll();

// 10. Top Selling Products
$stmt = $pdo->query("
    SELECT p.name, p.image, p.stock, SUM(oi.quantity) AS total_sold, SUM(oi.total) AS total_revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    GROUP BY oi.product_id
    ORDER BY total_sold DESC LIMIT 3
");
$topSelling = $stmt->fetchAll();

// 11. Low Stock Products Details
$stmt = $pdo->query("
    SELECT name, stock, minimum_stock
    FROM products
    WHERE stock <= minimum_stock
    ORDER BY stock ASC LIMIT 3
");
$lowStockProducts = $stmt->fetchAll();

// 12. Sales by Category (Percentage Calculation)
$stmt = $pdo->query("
    SELECT c.name, SUM(oi.total) AS category_revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    GROUP BY c.id
    ORDER BY category_revenue DESC LIMIT 4
");
$categorySales = $stmt->fetchAll();

$totalCategoryRevenue = array_sum(array_column($categorySales, 'category_revenue')) ?: 1;

// 13. Monthly Revenue (Current Year)
$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
$monthlyRevenue = array_fill(1, 12, 0);

$stmt = $pdo->query("
    SELECT MONTH(created_at) AS m, SUM(total) AS rev
    FROM orders 
    WHERE YEAR(created_at) = YEAR(CURDATE()) AND (payment_status = 'paid' OR order_status = 'delivered')
    GROUP BY MONTH(created_at)
");
while ($row = $stmt->fetch()) {
    $monthlyRevenue[(int)$row['m']] = (float)$row['rev'];
}
$maxRevenue = max($monthlyRevenue) ?: 1;
?>

<div class="row g-3">
    <!-- Revenue -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon primary"><i class="bi bi-currency-rupee"></i></div>
            <div class="stat-label">Total Revenue</div>
            <h3 class="stat-value">₹<?php echo number_format($totalRevenue, 2); ?></h3>
            <div class="stat-meta">
                <span class="trend-up">+100%</span>
                <span class="text-muted">live from database</span>
            </div>
        </div>
    </div>
    <!-- Total Orders -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon success"><i class="bi bi-bag-check"></i></div>
            <div class="stat-label">Total Orders</div>
            <h3 class="stat-value"><?php echo number_format($totalOrders); ?></h3>
            <div class="stat-meta">
                <span class="trend-up">+100%</span>
                <span class="text-muted">live from database</span>
            </div>
        </div>
    </div>
    <!-- Total Customers -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon info"><i class="bi bi-people"></i></div>
            <div class="stat-label">Total Customers</div>
            <h3 class="stat-value"><?php echo number_format($totalCustomers); ?></h3>
            <div class="stat-meta">
                <span class="trend-up">+100%</span>
                <span class="text-muted">live from database</span>
            </div>
        </div>
    </div>
    <!-- Total Products -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon warning"><i class="bi bi-box-seam"></i></div>
            <div class="stat-label">Total Products</div>
            <h3 class="stat-value"><?php echo number_format($totalProducts); ?></h3>
            <div class="stat-meta">
                <span class="trend-up">+100%</span>
                <span class="text-muted">live from database</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <!-- Pending Orders -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon warning"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-label">Pending Orders</div>
            <h3 class="stat-value"><?php echo number_format($pendingOrders); ?></h3>
            <div class="stat-meta"><span class="text-muted">awaiting action</span></div>
        </div>
    </div>
    <!-- Completed Orders -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon success"><i class="bi bi-check2-circle"></i></div>
            <div class="stat-label">Completed Orders</div>
            <h3 class="stat-value"><?php echo number_format($completedOrders); ?></h3>
            <div class="stat-meta"><span class="text-muted">delivered to customers</span></div>
        </div>
    </div>
    <!-- Low Stock -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon danger"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-label">Low Stock Products</div>
            <h3 class="stat-value"><?php echo number_format($lowStockCount); ?></h3>
            <div class="stat-meta"><span class="text-muted">needs replenishment</span></div>
        </div>
    </div>
    <!-- Active Delivery Boys -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon info"><i class="bi bi-truck"></i></div>
            <div class="stat-label">Active Delivery Boys</div>
            <h3 class="stat-value"><?php echo number_format($activeDeliveryBoys); ?></h3>
            <div class="stat-meta"><span class="text-muted">online and ready</span></div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <!-- Revenue Bar Chart -->
    <div class="col-xl-8">
        <div class="panel-card">
            <div class="section-heading">
                <h3>Revenue Overview (<?php echo date('Y'); ?>)</h3>
                <div class="d-flex gap-2">
                    <span class="badge bg-light text-dark">Monthly Revenue Report</span>
                </div>
            </div>
            <div class="chart-box">
                <div class="revenue-bars" style="display: flex; align-items: flex-end; justify-content: space-around; height: 200px; padding-bottom: 20px;">
                    <?php 
                    for ($m = 1; $m <= 12; $m++): 
                        $height = ($monthlyRevenue[$m] / $maxRevenue) * 100;
                        $height = max(5, $height); // show at least 5% bar for visibility
                    ?>
                        <div class="bar-col" style="display: flex; flex-direction: column; align-items: center; width: 8%;">
                            <div class="bar" style="height: <?php echo $height; ?>%; width: 100%; background-color: var(--admin-primary); border-radius: 4px;" title="₹<?php echo number_format($monthlyRevenue[$m]); ?>"></div>
                            <small class="mt-1" style="font-size: 0.75rem;"><?php echo $months[$m - 1]; ?></small>
                        </div>
                    <?php endfor; ?>
                </div>
                <div class="chart-legend mt-2 text-center">
                    <span><span class="legend-dot" style="background: var(--admin-primary); display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 5px;"></span>Monthly Sales Revenue (₹)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Sales -->
    <div class="col-xl-4">
        <div class="panel-card">
            <div class="section-heading">
                <h3>Sales by Category</h3>
                <a href="reports.php" class="text-decoration-none small">View reports</a>
            </div>
            <div class="donut-wrap d-flex justify-content-center align-items-center" style="height: 180px;">
                <div class="donut" style="width: 130px; height: 130px; border-radius: 50%; background: conic-gradient(var(--admin-primary) 0% 34%, #fbbf24 34% 54%, #60a5fa 54% 72%, #ef4444 72% 100%);"></div>
            </div>
            <div class="d-grid gap-2 mt-3 small text-muted">
                <?php 
                $colors = ['var(--admin-primary)', '#fbbf24', '#60a5fa', '#ef4444'];
                $idx = 0;
                if (empty($categorySales)): ?>
                    <div class="text-center">No sales data available.</div>
                <?php else: ?>
                    <?php foreach ($categorySales as $cat): 
                        $pct = round(($cat['category_revenue'] / $totalCategoryRevenue) * 100);
                        $color = $colors[$idx % 4];
                        $idx++;
                    ?>
                        <div class="d-flex justify-content-between">
                            <span><span class="legend-dot" style="background: <?php echo $color; ?>; display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 5px;"></span><?php echo htmlspecialchars($cat['name']); ?></span>
                            <strong><?php echo $pct; ?>%</strong>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <!-- Order Status -->
    <div class="col-xl-6">
        <div class="panel-card">
            <div class="section-heading">
                <h3>Order Fulfillment Status</h3>
                <button class="btn btn-admin-outline btn-sm">Export</button>
            </div>
            <div class="d-grid gap-3">
                <?php
                // Fetch Order Status Counts
                $statusCounts = array_fill_keys(['pending', 'confirmed', 'preparing', 'ready_for_pickup', 'picked_up', 'out_for_delivery', 'delivered', 'cancelled'], 0);
                $stmt = $pdo->query("SELECT order_status, COUNT(*) as qty FROM orders GROUP BY order_status");
                while ($row = $stmt->fetch()) {
                    $statusCounts[$row['order_status']] = (int)$row['qty'];
                }
                $totalStatusOrders = array_sum($statusCounts) ?: 1;

                $statuses = [
                    'pending' => ['label' => 'Pending', 'class' => 'bg-warning'],
                    'confirmed' => ['label' => 'Confirmed', 'class' => 'bg-info'],
                    'preparing' => ['label' => 'Preparing', 'class' => 'bg-secondary'],
                    'out_for_delivery' => ['label' => 'Out for Delivery', 'class' => 'bg-primary'],
                    'delivered' => ['label' => 'Delivered', 'class' => 'bg-success']
                ];

                foreach ($statuses as $key => $data):
                    $qty = $statusCounts[$key];
                    $pct = round(($qty / $totalStatusOrders) * 100);
                ?>
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span><?php echo $data['label']; ?> (<?php echo $qty; ?>)</span>
                            <strong><?php echo $pct; ?>%</strong>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar <?php echo $data['class']; ?>" style="width: <?php echo $pct; ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="col-xl-6">
        <div class="panel-card">
            <div class="section-heading">
                <h3>Recent Orders</h3>
                <a href="orders.php" class="btn btn-admin-primary btn-sm">Manage Orders</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentOrders)): ?>
                            <tr><td colspan="5" class="text-center py-3">No orders found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentOrders as $ro): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($ro['order_number']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($ro['customer_name'] ?? 'Guest'); ?></td>
                                    <td>₹<?php echo number_format($ro['total'], 2); ?></td>
                                    <td>
                                        <?php
                                        $badgeClass = 'badge-warning';
                                        if ($ro['order_status'] === 'delivered') $badgeClass = 'badge-success';
                                        elseif ($ro['order_status'] === 'cancelled') $badgeClass = 'badge-danger';
                                        elseif (in_array($ro['order_status'], ['picked_up', 'out_for_delivery'])) $badgeClass = 'badge-info';
                                        ?>
                                        <span class="badge-status <?php echo $badgeClass; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $ro['order_status'])); ?>
                                        </span>
                                    </td>
                                    <td><a href="order-details.php?id=<?php echo $ro['id']; ?>" class="btn btn-admin-outline btn-sm">View</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <!-- Top Selling -->
    <div class="col-xl-6">
        <div class="panel-card">
            <div class="section-heading">
                <h3>Top Selling Products</h3>
                <a href="product-report.php" class="btn btn-admin-outline btn-sm">See report</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Sold</th>
                            <th>Revenue</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($topSelling)): ?>
                            <tr><td colspan="4" class="text-center py-3">No items sold yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($topSelling as $tp): 
                                $pimage = !empty($tp['image']) ? '../assets/uploads/products/' . htmlspecialchars($tp['image']) : 'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=120&q=80';
                            ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo $pimage; ?>" class="product-thumb me-2" alt="<?php echo htmlspecialchars($tp['name']); ?>">
                                        <?php echo htmlspecialchars($tp['name']); ?>
                                    </td>
                                    <td><?php echo number_format($tp['total_sold']); ?></td>
                                    <td>₹<?php echo number_format($tp['total_revenue'], 2); ?></td>
                                    <td>
                                        <span class="badge-status <?php echo $tp['stock'] > 15 ? 'badge-success' : 'badge-warning'; ?>">
                                            <?php echo $tp['stock']; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Low Stock Alert -->
    <div class="col-xl-6">
        <div class="panel-card">
            <div class="section-heading">
                <h3>Low Stock Products</h3>
                <a href="inventory.php" class="btn btn-admin-primary btn-sm">Update Stock</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Current</th>
                            <th>Minimum</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($lowStockProducts)): ?>
                            <tr><td colspan="4" class="text-center py-3 text-success">All products are well stocked! <i class="bi bi-check-circle-fill"></i></td></tr>
                        <?php else: ?>
                            <?php foreach ($lowStockProducts as $lp): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($lp['name']); ?></td>
                                    <td><strong><?php echo $lp['stock']; ?></strong></td>
                                    <td><?php echo $lp['minimum_stock']; ?></td>
                                    <td>
                                        <span class="badge-status <?php echo $lp['stock'] == 0 ? 'badge-danger' : 'badge-warning'; ?>">
                                            <?php echo $lp['stock'] == 0 ? 'Out of Stock' : 'Low Stock'; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
