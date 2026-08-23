<?php
$pageTitle = 'Track Order | QuickCart';
require '../config/database.php';
require 'includes/header.php';
?>

<div class="container py-4">
    <div class="page-hero">
        <div class="breadcrumb">My Orders / Track Order</div>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 class="section-title mb-1">Track order</h1>
                <div class="section-subtitle mb-0">Order #QK10482</div>
            </div>
            <span class="status-pill">Out for delivery</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="section-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="small text-muted">Estimated delivery</div>
                        <div class="fw-bold fs-5">Today, 6:30 PM</div>
                    </div>
                    <button class="btn btn-outline-success" type="button">Call support</button>
                </div>

                <div class="timeline">
                    <div class="timeline-item active">
                        <span class="time-label">Order placed</span>
                        <div>Today, 2:15 PM</div>
                    </div>
                    <div class="timeline-item active">
                        <span class="time-label">Order confirmed</span>
                        <div>Today, 2:45 PM</div>
                    </div>
                    <div class="timeline-item active">
                        <span class="time-label">Packing</span>
                        <div>Today, 3:10 PM</div>
                    </div>
                    <div class="timeline-item active">
                        <span class="time-label">Ready for pickup</span>
                        <div>Today, 4:20 PM</div>
                    </div>
                    <div class="timeline-item active">
                        <span class="time-label">Out for delivery</span>
                        <div>Today, 5:15 PM</div>
                    </div>
                    <div class="timeline-item">
                        <span class="time-label">Delivered</span>
                        <div>Expected by 6:30 PM</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="delivery-boy">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img class="avatar" src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=500&q=80" alt="Delivery boy">
                    <div>
                        <div class="fw-bold">Aman Verma</div>
                        <div class="rating-badge"><i class="bi bi-star-fill"></i> 4.9</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 text-muted mb-3">
                    <i class="bi bi-telephone-fill text-success"></i>
                    <span>+91 98765 99880</span>
                </div>
                <button class="btn btn-success w-100" type="button">Call rider</button>
            </div>

            <div class="section-card mt-4">
                <h5 class="mb-3">Delivery address</h5>
                <p class="mb-0 text-muted">Flat 402, Green Valley Apartments, Sector 18, Noida, Uttar Pradesh 201301</p>
            </div>

            <div class="section-card mt-4">
                <h5 class="mb-3">Map</h5>
                <div class="map-placeholder">
                    <div class="map-pin"><i class="bi bi-geo-alt-fill"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-card mt-4">
        <h4 class="mb-3">Ordered items</h4>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&w=900&q=80" alt="item" style="width:60px;height:60px;border-radius:12px;object-fit:cover;">
                    <div>
                        <div class="fw-bold">Red Apples</div>
                        <div class="text-muted small">Qty: 1 • ₹129</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=900&q=80" alt="item" style="width:60px;height:60px;border-radius:12px;object-fit:cover;">
                    <div>
                        <div class="fw-bold">Whole Milk</div>
                        <div class="text-muted small">Qty: 2 • ₹59 each</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
