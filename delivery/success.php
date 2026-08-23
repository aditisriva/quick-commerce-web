<?php
$pageTitle = 'Delivery Success';
include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <div class="card-delivery p-4 text-center">
        <div class="mx-auto" style="width:90px;height:90px;border-radius:50%;background:rgba(31,170,91,0.14);display:grid;place-items:center;color:var(--delivery-primary-dark);font-size:2.5rem;">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <h2 class="mt-3 fw-bold">Delivery completed</h2>
        <p class="text-muted mb-4">Order QC10245 has been successfully delivered and the proof of delivery has been recorded.</p>

        <div class="row g-3 text-start mb-4">
            <div class="col-md-4">
                <div class="info-box"><small>Amount</small><strong>₹1,540</strong></div>
            </div>
            <div class="col-md-4">
                <div class="info-box"><small>Delivery fee</small><strong>₹70</strong></div>
            </div>
            <div class="col-md-4">
                <div class="info-box"><small>Earnings</small><strong>₹150</strong></div>
            </div>
        </div>

        <div class="action-row justify-content-center">
            <a href="dashboard.php" class="btn-accept">Back to dashboard</a>
            <a href="history.php" class="btn-secondary">View history</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
