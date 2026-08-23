<?php
$pageTitle = 'Dashboard';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="row g-3">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon primary"><i class="bi bi-currency-rupee"></i></div>
            <div class="stat-label">Total Revenue</div>
            <h3 class="stat-value">₹4,28,500</h3>
            <div class="stat-meta">
                <span class="trend-up">+18.2%</span>
                <span class="text-muted">vs last month</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon success"><i class="bi bi-bag-check"></i></div>
            <div class="stat-label">Total Orders</div>
            <h3 class="stat-value">12,680</h3>
            <div class="stat-meta">
                <span class="trend-up">+12.4%</span>
                <span class="text-muted">vs last month</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon info"><i class="bi bi-people"></i></div>
            <div class="stat-label">Total Customers</div>
            <h3 class="stat-value">8,420</h3>
            <div class="stat-meta">
                <span class="trend-up">+9.1%</span>
                <span class="text-muted">vs last month</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon warning"><i class="bi bi-box-seam"></i></div>
            <div class="stat-label">Total Products</div>
            <h3 class="stat-value">1,240</h3>
            <div class="stat-meta">
                <span class="trend-up">+5.6%</span>
                <span class="text-muted">vs last month</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon warning"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-label">Pending Orders</div>
            <h3 class="stat-value">1,248</h3>
            <div class="stat-meta"><span class="trend-down">-2.3%</span><span class="text-muted">today</span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon success"><i class="bi bi-check2-circle"></i></div>
            <div class="stat-label">Completed Orders</div>
            <h3 class="stat-value">10,420</h3>
            <div class="stat-meta"><span class="trend-up">+7.9%</span><span class="text-muted">this week</span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon danger"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-label">Low Stock Products</div>
            <h3 class="stat-value">142</h3>
            <div class="stat-meta"><span class="trend-down">+4.8%</span><span class="text-muted">needs attention</span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon info"><i class="bi bi-truck"></i></div>
            <div class="stat-label">Active Delivery Boys</div>
            <h3 class="stat-value">218</h3>
            <div class="stat-meta"><span class="trend-up">+5.4%</span><span class="text-muted">online</span></div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-xl-8">
        <div class="panel-card">
            <div class="section-heading">
                <h3>Revenue Overview</h3>
                <div class="d-flex gap-2">
                    <button class="btn btn-admin-outline btn-sm">Today</button>
                    <button class="btn btn-admin-outline btn-sm">Week</button>
                    <button class="btn btn-admin-primary btn-sm">Month</button>
                </div>
            </div>
            <div class="chart-box">
                <div class="revenue-bars">
                    <div class="bar-col"><div class="bar" style="height: 35%;"></div><small>Jan</small></div>
                    <div class="bar-col"><div class="bar" style="height: 42%;"></div><small>Feb</small></div>
                    <div class="bar-col"><div class="bar" style="height: 52%;"></div><small>Mar</small></div>
                    <div class="bar-col"><div class="bar" style="height: 64%;"></div><small>Apr</small></div>
                    <div class="bar-col"><div class="bar" style="height: 60%;"></div><small>May</small></div>
                    <div class="bar-col"><div class="bar secondary" style="height: 80%;"></div><small>Jun</small></div>
                    <div class="bar-col"><div class="bar" style="height: 75%;"></div><small>Jul</small></div>
                    <div class="bar-col"><div class="bar secondary" style="height: 90%;"></div><small>Aug</small></div>
                </div>
                <div class="chart-legend">
                    <span><span class="legend-dot" style="background: var(--admin-primary);"></span>Revenue</span>
                    <span><span class="legend-dot" style="background: #4a90e2;"></span>Orders</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="panel-card">
            <div class="section-heading">
                <h3>Sales by Category</h3>
                <a href="reports.php" class="text-decoration-none small">View all</a>
            </div>
            <div class="donut-wrap">
                <div class="donut"></div>
            </div>
            <div class="d-grid gap-2 mt-3 small text-muted">
                <div class="d-flex justify-content-between"><span><span class="legend-dot" style="background: var(--admin-primary);"></span>Fruits & Veg</span><strong>34%</strong></div>
                <div class="d-flex justify-content-between"><span><span class="legend-dot" style="background: #fbbf24;"></span>Dairy</span><strong>20%</strong></div>
                <div class="d-flex justify-content-between"><span><span class="legend-dot" style="background: #60a5fa;"></span>Snacks</span><strong>18%</strong></div>
                <div class="d-flex justify-content-between"><span><span class="legend-dot" style="background: #ef4444;"></span>Household</span><strong>14%</strong></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-xl-6">
        <div class="panel-card">
            <div class="section-heading">
                <h3>Order Status</h3>
                <button class="btn btn-admin-outline btn-sm">Export</button>
            </div>
            <div class="d-grid gap-3">
                <div class="d-flex justify-content-between align-items-center"><span>Pending</span><strong>26%</strong></div>
                <div class="progress" style="height: 8px;"><div class="progress-bar bg-warning" style="width: 26%"></div></div>
                <div class="d-flex justify-content-between align-items-center"><span>Confirmed</span><strong>18%</strong></div>
                <div class="progress" style="height: 8px;"><div class="progress-bar bg-info" style="width: 18%"></div></div>
                <div class="d-flex justify-content-between align-items-center"><span>Preparing</span><strong>16%</strong></div>
                <div class="progress" style="height: 8px;"><div class="progress-bar bg-secondary" style="width: 16%"></div></div>
                <div class="d-flex justify-content-between align-items-center"><span>Out for Delivery</span><strong>22%</strong></div>
                <div class="progress" style="height: 8px;"><div class="progress-bar bg-primary" style="width: 22%"></div></div>
                <div class="d-flex justify-content-between align-items-center"><span>Delivered</span><strong>15%</strong></div>
                <div class="progress" style="height: 8px;"><div class="progress-bar bg-success" style="width: 15%"></div></div>
            </div>
        </div>
    </div>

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
                        <tr>
                            <td>#QC10245</td>
                            <td>Priya Sharma</td>
                            <td>₹1,240</td>
                            <td><span class="badge-status badge-warning">Preparing</span></td>
                            <td><a href="order-details.php" class="btn btn-admin-outline btn-sm">View</a></td>
                        </tr>
                        <tr>
                            <td>#QC10244</td>
                            <td>Rohit Verma</td>
                            <td>₹980</td>
                            <td><span class="badge-status badge-success">Delivered</span></td>
                            <td><a href="order-details.php" class="btn btn-admin-outline btn-sm">View</a></td>
                        </tr>
                        <tr>
                            <td>#QC10243</td>
                            <td>Neha Patel</td>
                            <td>₹660</td>
                            <td><span class="badge-status badge-info">Out for Delivery</span></td>
                            <td><a href="order-details.php" class="btn btn-admin-outline btn-sm">View</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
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
                        <tr>
                            <td><img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=120&q=80" class="product-thumb me-2" alt="Milk">Amul Taaza Milk</td>
                            <td>1,381</td>
                            <td>₹48,335</td>
                            <td><span class="badge-status badge-success">89</span></td>
                        </tr>
                        <tr>
                            <td><img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=120&q=80" class="product-thumb me-2" alt="Atta">Aashirvaad Atta</td>
                            <td>1,012</td>
                            <td>₹41,480</td>
                            <td><span class="badge-status badge-warning">64</span></td>
                        </tr>
                        <tr>
                            <td><img src="https://images.unsplash.com/photo-1621506289937-a8e4df240857?auto=format&fit=crop&w=120&q=80" class="product-thumb me-2" alt="Juice">Orange Juice</td>
                            <td>864</td>
                            <td>₹29,240</td>
                            <td><span class="badge-status badge-secondary">44</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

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
                        <tr>
                            <td>Fresh Bananas</td>
                            <td>12</td>
                            <td>30</td>
                            <td><span class="badge-status badge-danger">Low</span></td>
                        </tr>
                        <tr>
                            <td>Britannia Bread</td>
                            <td>14</td>
                            <td>25</td>
                            <td><span class="badge-status badge-warning">Low</span></td>
                        </tr>
                        <tr>
                            <td>Fresh Tomatoes</td>
                            <td>8</td>
                            <td>20</td>
                            <td><span class="badge-status badge-danger">Critical</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
