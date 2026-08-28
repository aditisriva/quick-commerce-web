<?php
$pageTitle = 'Reports';
include '../config/database.php';
include 'includes/admin-header.php';

// Date range defaults
$fromDate = sanitizeInput($_GET['from'] ?? date('Y-m-01'));  // First of current month
$toDate   = sanitizeInput($_GET['to'] ?? date('Y-m-d'));     // Today

// ============================================================
// SUMMARY KPIs
// ============================================================
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) AS total_orders,
        COALESCE(SUM(total), 0) AS gross_revenue,
        COALESCE(SUM(discount), 0) AS total_discount,
        COALESCE(SUM(delivery_fee), 0) AS total_delivery_fee,
        COALESCE(SUM(tax), 0) AS total_tax
    FROM orders 
    WHERE order_status NOT IN ('cancelled') 
      AND DATE(created_at) BETWEEN ? AND ?
");
$stmt->execute([$fromDate, $toDate]);
$summary = $stmt->fetch();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE order_status = 'delivered' AND DATE(created_at) BETWEEN ? AND ?");
$stmt->execute([$fromDate, $toDate]);
$deliveredOrders = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE order_status = 'cancelled' AND DATE(created_at) BETWEEN ? AND ?");
$stmt->execute([$fromDate, $toDate]);
$cancelledOrders = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(DISTINCT user_id) FROM orders WHERE DATE(created_at) BETWEEN ? AND ?");
$stmt->execute([$fromDate, $toDate]);
$uniqueCustomers = (int)$stmt->fetchColumn();

// ============================================================
// DAILY REVENUE TREND (Last 30 days or selected range)
// ============================================================
$stmt = $pdo->prepare("
    SELECT DATE(created_at) AS sale_date, 
           COUNT(*) AS order_count, 
           COALESCE(SUM(total), 0) AS revenue
    FROM orders 
    WHERE order_status NOT IN ('cancelled') 
      AND DATE(created_at) BETWEEN ? AND ?
    GROUP BY DATE(created_at)
    ORDER BY sale_date ASC
");
$stmt->execute([$fromDate, $toDate]);
$dailyRevenue = $stmt->fetchAll();

// ============================================================
// TOP SELLING PRODUCTS in period
// ============================================================
$stmt = $pdo->prepare("
    SELECT p.name, p.sku, 
           SUM(oi.quantity) AS units_sold, 
           SUM(oi.total) AS revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.order_status NOT IN ('cancelled') 
      AND DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY p.id
    ORDER BY units_sold DESC LIMIT 10
");
$stmt->execute([$fromDate, $toDate]);
$topProducts = $stmt->fetchAll();

// ============================================================
// REVENUE BY CATEGORY
// ============================================================
$stmt = $pdo->prepare("
    SELECT c.name AS category, 
           SUM(oi.total) AS revenue,
           SUM(oi.quantity) AS units
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.order_status NOT IN ('cancelled') 
      AND DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY c.id
    ORDER BY revenue DESC LIMIT 10
");
$stmt->execute([$fromDate, $toDate]);
$categoryRevenue = $stmt->fetchAll();

// Build chart data for revenue trend
$chartLabels = json_encode(array_column($dailyRevenue, 'sale_date'));
$chartRevenue = json_encode(array_column($dailyRevenue, 'revenue'));
$chartOrders = json_encode(array_column($dailyRevenue, 'order_count'));
?>

<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Reports & Analytics</h1>
        <p class="page-subtitle">Platform-wide performance metrics and revenue insights.</p>
    </div>
</div>

<!-- Date Range Filter -->
<form method="get" class="toolbar mb-3">
    <div class="col-md-3 px-0">
        <label class="form-label small text-muted mb-1">From Date</label>
        <input type="date" name="from" class="form-control" value="<?php echo $fromDate; ?>">
    </div>
    <div class="col-md-3 px-0">
        <label class="form-label small text-muted mb-1">To Date</label>
        <input type="date" name="to" class="form-control" value="<?php echo $toDate; ?>">
    </div>
    <div class="d-flex align-items-end">
        <button type="submit" class="btn btn-admin-primary">Apply Filter</button>
        <a href="reports.php" class="btn btn-admin-outline ms-2">Reset</a>
    </div>
</form>

<!-- KPI Cards -->
<div class="row g-3 mb-3">
    <div class="col-xl-2 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Gross Revenue</div>
            <h3 class="stat-value">₹<?php echo number_format($summary['gross_revenue'], 0); ?></h3>
        </div>
    </div>
    <div class="col-xl-2 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Total Orders</div>
            <h3 class="stat-value"><?php echo (int)$summary['total_orders']; ?></h3>
        </div>
    </div>
    <div class="col-xl-2 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Delivered</div>
            <h3 class="stat-value"><?php echo $deliveredOrders; ?></h3>
        </div>
    </div>
    <div class="col-xl-2 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Cancelled</div>
            <h3 class="stat-value"><?php echo $cancelledOrders; ?></h3>
        </div>
    </div>
    <div class="col-xl-2 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Unique Customers</div>
            <h3 class="stat-value"><?php echo $uniqueCustomers; ?></h3>
        </div>
    </div>
    <div class="col-xl-2 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Total Discounts</div>
            <h3 class="stat-value">₹<?php echo number_format($summary['total_discount'], 0); ?></h3>
        </div>
    </div>
</div>

<!-- Revenue Trend Chart -->
<div class="panel-card mb-3">
    <div class="section-heading"><h3>Daily Revenue Trend</h3></div>
    <canvas id="revenueChart" style="max-height: 280px;"></canvas>
</div>

<div class="row g-3">
    <!-- Top Products -->
    <div class="col-lg-7">
        <div class="panel-card">
            <div class="section-heading"><h3>Top Selling Products</h3></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Units Sold</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($topProducts)): ?>
                            <tr><td colspan="5" class="text-center py-3 text-muted">No data for this period.</td></tr>
                        <?php else: ?>
                            <?php foreach ($topProducts as $i => $p): ?>
                                <tr>
                                    <td><strong>#<?php echo $i + 1; ?></strong></td>
                                    <td><?php echo htmlspecialchars($p['name']); ?></td>
                                    <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars($p['sku']); ?></span></td>
                                    <td><?php echo (int)$p['units_sold']; ?></td>
                                    <td><strong>₹<?php echo number_format($p['revenue'], 2); ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Category Revenue -->
    <div class="col-lg-5">
        <div class="panel-card">
            <div class="section-heading"><h3>Revenue by Category</h3></div>
            <?php if (empty($categoryRevenue)): ?>
                <div class="text-muted text-center py-3">No data for this period.</div>
            <?php else: ?>
                <?php 
                $maxRev = $categoryRevenue[0]['revenue'] ?? 1;
                foreach ($categoryRevenue as $cat): 
                    $pct = min(100, round(($cat['revenue'] / $maxRev) * 100));
                ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1 small">
                            <span><?php echo htmlspecialchars($cat['category']); ?></span>
                            <strong>₹<?php echo number_format($cat['revenue'], 0); ?></strong>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 4px;">
                            <div class="progress-bar" style="width: <?php echo $pct; ?>%; background: var(--admin-primary); border-radius: 4px;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo $chartLabels; ?>,
        datasets: [{
            label: 'Revenue (₹)',
            data: <?php echo $chartRevenue; ?>,
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99,102,241,0.1)',
            borderWidth: 2,
            tension: 0.4,
            fill: true,
            pointRadius: 4,
            pointBackgroundColor: '#6366f1'
        }, {
            label: 'Orders',
            data: <?php echo $chartOrders; ?>,
            borderColor: '#22c55e',
            backgroundColor: 'rgba(34,197,94,0.08)',
            borderWidth: 2,
            tension: 0.4,
            fill: false,
            pointRadius: 4,
            pointBackgroundColor: '#22c55e',
            yAxisID: 'y2'
        }]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { position: 'top' }, tooltip: {} },
        scales: {
            x: { grid: { display: false } },
            y: {
                beginAtZero: true,
                ticks: { callback: v => '₹' + v.toLocaleString() },
                grid: { color: 'rgba(0,0,0,0.05)' }
            },
            y2: {
                beginAtZero: true,
                position: 'right',
                grid: { display: false },
                ticks: { stepSize: 1 }
            }
        }
    }
});
</script>

<?php include 'includes/admin-footer.php'; ?>
