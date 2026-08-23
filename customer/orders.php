<?php
$pageTitle = 'My Orders | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="container py-4">
    <div class="page-hero">
        <div class="breadcrumb">Profile / My Orders</div>
        <h1 class="section-title mb-1">My orders</h1>
        <div class="section-subtitle mb-0">Track your active, completed and cancelled orders</div>
    </div>

    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#activeOrders" type="button">Active</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#completedOrders" type="button">Completed</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#cancelledOrders" type="button">Cancelled</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="activeOrders">
            <?php foreach ($orders as $order): if ($order['type'] !== 'Active') continue; ?>
                <div class="order-card">
                    <div class="order-top">
                        <div>
                            <div class="fw-bold">Order #<?php echo $order['id']; ?></div>
                            <div class="text-muted small"><?php echo $order['date']; ?></div>
                        </div>
                        <span class="status-pill"><?php echo $order['status']; ?></span>
                    </div>
                    <div class="order-products">
                        <img src="https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&w=900&q=80" alt="order item">
                        <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=900&q=80" alt="order item">
                        <img src="https://images.unsplash.com/photo-1588712936301-1c48d12b2e15?auto=format&fit=crop&w=900&q=80" alt="order item">
                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="text-muted small"><?php echo $order['items']; ?> items • Total ₹<?php echo $order['amount']; ?></div>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="order-details.php" class="btn btn-outline-success btn-sm">View Details</a>
                            <a href="track-order.php" class="btn btn-success btn-sm">Track Order</a>
                            <button class="btn btn-light btn-sm" type="button">Reorder</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="tab-pane fade" id="completedOrders">
            <?php foreach ($orders as $order): if ($order['type'] !== 'Completed') continue; ?>
                <div class="order-card">
                    <div class="order-top">
                        <div>
                            <div class="fw-bold">Order #<?php echo $order['id']; ?></div>
                            <div class="text-muted small"><?php echo $order['date']; ?></div>
                        </div>
                        <span class="status-pill"><?php echo $order['status']; ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="text-muted small"><?php echo $order['items']; ?> items • Total ₹<?php echo $order['amount']; ?></div>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="order-details.php" class="btn btn-outline-success btn-sm">View Details</a>
                            <button class="btn btn-success btn-sm" type="button">Reorder</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="tab-pane fade" id="cancelledOrders">
            <?php foreach ($orders as $order): if ($order['type'] !== 'Cancelled') continue; ?>
                <div class="order-card">
                    <div class="order-top">
                        <div>
                            <div class="fw-bold">Order #<?php echo $order['id']; ?></div>
                            <div class="text-muted small"><?php echo $order['date']; ?></div>
                        </div>
                        <span class="status-pill"><?php echo $order['status']; ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="text-muted small"><?php echo $order['items']; ?> items • Total ₹<?php echo $order['amount']; ?></div>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="order-details.php" class="btn btn-outline-success btn-sm">View Details</a>
                            <button class="btn btn-success btn-sm" type="button">Reorder</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
