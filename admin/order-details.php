<?php
$pageTitle = 'Order Details';
include '../config/database.php';
include 'includes/admin-header.php';
?>
<div class="page-header mb-3">
    <div>
        <h1 class="page-title">Order #QC10245</h1>
        <p class="page-subtitle">Customer order summary and fulfillment details.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-admin-outline">Print Invoice</button>
        <button class="btn btn-admin-primary">Update Status</button>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="panel-card mb-3">
            <div class="section-heading">
                <h3>Customer Details</h3>
                <span class="badge-status badge-warning">Preparing</span>
            </div>
            <div class="row g-3">
                <div class="col-md-6"><strong>Name:</strong><div>Priya Sharma</div></div>
                <div class="col-md-6"><strong>Email:</strong><div>priya@example.com</div></div>
                <div class="col-md-6"><strong>Phone:</strong><div>+91 98765 43210</div></div>
                <div class="col-md-6"><strong>Address:</strong><div>Flat 304, Lotus Residency, Noida</div></div>
            </div>
        </div>

        <div class="panel-card">
            <div class="section-heading">
                <h3>Order Items</h3>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr><th>Product</th><th>Qty</th><th>Unit Price</th><th>Discount</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        <tr><td><div class="d-flex align-items-center gap-2"><img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=80&q=80" class="product-thumb" alt="Milk">Amul Milk</div></td><td>2</td><td>₹65</td><td>₹10</td><td>₹120</td></tr>
                        <tr><td><div class="d-flex align-items-center gap-2"><img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=80&q=80" class="product-thumb" alt="Atta">Aashirvaad Atta</div></td><td>1</td><td>₹249</td><td>₹25</td><td>₹224</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel-card mb-3">
            <div class="section-heading"><h3>Price Summary</h3></div>
            <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong>₹1,420</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Discount</span><strong>-₹120</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Coupon</span><strong>-₹50</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Delivery Fee</span><strong>₹40</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Tax</span><strong>₹75</strong></div>
            <hr>
            <div class="d-flex justify-content-between"><span>Grand Total</span><strong>₹1,365</strong></div>
        </div>

        <div class="panel-card mb-3">
            <div class="section-heading"><h3>Delivery</h3></div>
            <div><strong>Assigned Boy:</strong> Ravi Kumar</div>
            <div><strong>Phone:</strong> +91 98980 12345</div>
            <div><strong>Status:</strong> <span class="badge-status badge-warning">Out for Pickup</span></div>
        </div>

        <div class="panel-card">
            <div class="section-heading"><h3>Order Timeline</h3></div>
            <ul class="timeline-list">
                <li>Order placed</li>
                <li>Order confirmed</li>
                <li>Preparing</li>
                <li>Ready for pickup</li>
                <li>Out for delivery</li>
            </ul>
        </div>
    </div>
</div>
<?php include 'includes/admin-footer.php'; ?>
