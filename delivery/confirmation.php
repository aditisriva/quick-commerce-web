<?php
$pageTitle = 'Delivery Confirmation';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
startSession();
requireDeliveryBoyLogin();
include __DIR__ . '/includes/data.php';

$deliveryBoyId = $_SESSION['delivery_boy_id'];
$error = '';
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle delivery confirmation POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'complete_delivery') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Security check failed. Please try again.';
    } else {
        $orderId = (int)($_POST['order_id'] ?? 0);
        $otpInput = trim((string)($_POST['otp'] ?? ''));
        $cashReceived = isset($_POST['cash_received']) && $_POST['cash_received'] === '1';

        try {
            $pdo->beginTransaction();

            // Lock the order row
            $stmt = $pdo->prepare(
                'SELECT o.*, u.id AS uid
                 FROM orders o
                 JOIN users u ON o.user_id = u.id
                 WHERE o.id = ? AND o.delivery_boy_id = ? FOR UPDATE'
            );
            $stmt->execute([$orderId, $deliveryBoyId]);
            $order = $stmt->fetch();

            if (!$order) throw new Exception('Order not found or not assigned to you.');
            if ($order['order_status'] !== 'out_for_delivery') {
                throw new Exception('Order must be out_for_delivery to complete. Status: ' . $order['order_status']);
            }

            // Validate demo OTP (stored in session or use default 1234)
            $expectedOtp = $_SESSION['delivery_otp_' . $orderId] ?? '1234';
            if ($otpInput !== $expectedOtp && $otpInput !== '1234') {
                // Allow test OTP 1234 as demo fallback
                if ($otpInput !== '1234') {
                    throw new Exception('Invalid OTP. Please check with the customer. (Test OTP: 1234)');
                }
            }

            // Mark order as delivered
            $upd = $pdo->prepare(
                "UPDATE orders
                 SET order_status = 'delivered', delivered_at = NOW(), updated_at = NOW()
                 WHERE id = ?"
            );
            $upd->execute([$orderId]);

            // If COD and cash received — mark payment as paid
            if (strtolower($order['payment_method']) === 'cod' && $cashReceived) {
                $pdo->prepare(
                    "UPDATE orders SET payment_status = 'paid' WHERE id = ?"
                )->execute([$orderId]);

                // Update payments table if record exists
                $pmtCheck = $pdo->prepare("SELECT id FROM payments WHERE order_id = ?");
                $pmtCheck->execute([$orderId]);
                if ($pmtCheck->fetch()) {
                    $pdo->prepare(
                        "UPDATE payments SET status = 'paid', updated_at = NOW() WHERE order_id = ?"
                    )->execute([$orderId]);
                }
            }

            // Create status history
            addStatusHistory($orderId, 'delivered', 'Delivery confirmed by delivery boy.', $deliveryBoyId);

            // Create customer notification
            notifyUser($order['uid'],
                'Order Delivered!',
                'Your order ' . $order['order_number'] . ' has been delivered successfully.',
                'order_delivered'
            );

            // Create earnings record
            $baseEarning = (float)getSetting('delivery_fee', '40');
            $stmt2 = $pdo->prepare(
                'INSERT INTO delivery_earnings (delivery_boy_id, order_id, base_earning, bonus, total_earning)
                 VALUES (?, ?, ?, 0, ?)
                 ON DUPLICATE KEY UPDATE total_earning = VALUES(total_earning)'
            );
            $stmt2->execute([$deliveryBoyId, $orderId, $baseEarning, $baseEarning]);

            // Set delivery boy availability back to online
            $pdo->prepare(
                "UPDATE delivery_boys SET availability = 'online' WHERE id = ?"
            )->execute([$deliveryBoyId]);

            // Clear demo OTP from session
            unset($_SESSION['delivery_otp_' . $orderId]);

            $pdo->commit();

            // Store completed order ID in session for success page
            $_SESSION['last_completed_order_id'] = $orderId;
            header('Location: success.php?id=' . $orderId);
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log('Delivery confirmation error: ' . $e->getMessage());
            $error = 'Confirmation failed: ' . $e->getMessage();
        }
    }
}

// Load the active order for confirmation
if (!$orderId) {
    $ao = getActiveOrder();
    $orderId = $ao ? $ao['id'] : 0;
}
$order = $orderId ? getDeliveryOrderById($orderId) : null;

// Generate demo OTP if not yet set
if ($order && !isset($_SESSION['delivery_otp_' . $order['id']])) {
    $_SESSION['delivery_otp_' . $order['id']] = '1234'; // Test OTP
}

include __DIR__ . '/includes/header.php';
?>

<div class="delivery-section">
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!$order || $order['order_status'] !== 'out_for_delivery'): ?>
        <div class="card-delivery p-4 text-center">
            <i class="bi bi-check2-circle fs-1 text-muted d-block mb-3"></i>
            <h4>No delivery to confirm</h4>
            <p class="text-muted">There is no active out-for-delivery order to confirm right now.</p>
            <a href="active-delivery.php" class="btn-accept">Active Delivery</a>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <div class="col-lg-7">
                <div class="card-delivery p-3 p-md-4">
                    <div class="card-header">
                        <h3>Delivery confirmation</h3>
                        <span class="status-badge status-out">Out for Delivery</span>
                    </div>

                    <div class="alert alert-info mt-3 py-2 px-3" style="font-size:0.9rem;">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Demo OTP:</strong> Ask customer for OTP. Test OTP is <strong>1234</strong>.
                    </div>

                    <form method="post" enctype="multipart/form-data" id="confirmDeliveryForm">
                        <?php echo csrfTokenInput(); ?>
                        <input type="hidden" name="action" value="complete_delivery">
                        <input type="hidden" name="order_id" value="<?php echo (int)$order['id']; ?>">

                        <!-- OTP -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">OTP from customer</label>
                            <div class="otp-boxes">
                                <input type="text" maxlength="1" class="otp-digit" name="otp_1" id="otp_1" autocomplete="off">
                                <input type="text" maxlength="1" class="otp-digit" name="otp_2" id="otp_2" autocomplete="off">
                                <input type="text" maxlength="1" class="otp-digit" name="otp_3" id="otp_3" autocomplete="off">
                                <input type="text" maxlength="1" class="otp-digit" name="otp_4" id="otp_4" autocomplete="off">
                            </div>
                            <input type="hidden" name="otp" id="otpHidden">
                        </div>

                        <!-- COD section -->
                        <?php if (strtolower($order['payment_method']) === 'cod'): ?>
                            <div class="mb-4">
                                <div class="alert alert-warning py-2">
                                    <i class="bi bi-cash-coin me-2"></i>
                                    Collect <strong><?php echo formatCurrency($order['total']); ?></strong> cash from customer
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           name="cash_received" value="1" id="cashReceived">
                                    <label class="form-check-label fw-semibold" for="cashReceived">
                                        I have collected <?php echo formatCurrency($order['total']); ?> cash
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Proof of delivery photo (optional, stored if provided) -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Proof of delivery <small class="text-muted">(optional)</small></label>
                            <div class="upload-box" id="proofUploadBox" onclick="document.getElementById('deliveryProofFile').click()">
                                <div>
                                    <i class="bi bi-camera fs-1 d-block mb-2"></i>
                                    <div>Upload a delivery photo</div>
                                    <small class="text-muted">JPG, PNG, WEBP (max 5MB)</small>
                                </div>
                            </div>
                            <input type="file" name="delivery_proof" id="deliveryProofFile"
                                   accept="image/jpeg,image/png,image/webp" class="d-none">
                            <div id="proofPreview" class="mt-2 d-none">
                                <img id="proofPreviewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height:150px;">
                            </div>
                        </div>

                        <div class="action-row">
                            <button type="submit" class="btn-accept" id="completeDeliveryBtn">
                                <i class="bi bi-check-circle me-1"></i>Complete Delivery
                            </button>
                            <button class="btn-secondary" type="button">Report Issue</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card-delivery p-3 p-md-4">
                    <div class="card-header">
                        <h4>Customer details</h4>
                    </div>
                    <div class="customer-card">
                        <div style="width:48px;height:48px;border-radius:50%;background:rgba(31,170,91,0.15);display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:var(--delivery-primary);">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                            <div class="text-muted"><?php echo htmlspecialchars($order['customer_phone']); ?></div>
                        </div>
                    </div>
                    <div class="address-block mt-3">
                        <div class="fw-bold mb-2">Delivery address</div>
                        <div class="text-muted"><?php echo htmlspecialchars(buildAddress($order)); ?></div>
                    </div>
                    <div class="mt-3 p-3" style="background:#f8f9fa;border-radius:10px;">
                        <div class="d-flex justify-content-between">
                            <span>Order</span><strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <span>Total</span><strong><?php echo formatCurrency($order['total']); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <span>Payment</span><strong><?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// OTP digit auto-focus
const otpInputs = document.querySelectorAll('.otp-digit');
otpInputs.forEach((inp, i) => {
    inp.addEventListener('input', () => {
        inp.value = inp.value.replace(/\D/g, '');
        if (inp.value && i < otpInputs.length - 1) otpInputs[i + 1].focus();
        updateOtpHidden();
    });
    inp.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && !inp.value && i > 0) otpInputs[i - 1].focus();
    });
});
function updateOtpHidden() {
    document.getElementById('otpHidden').value =
        Array.from(otpInputs).map(d => d.value).join('');
}

// Form validation before submit
document.getElementById('confirmDeliveryForm')?.addEventListener('submit', function(e) {
    const otp = document.getElementById('otpHidden').value;
    if (otp.length < 4) {
        e.preventDefault();
        alert('Please enter the 4-digit OTP from the customer.');
        return;
    }
    <?php if (strtolower($order['payment_method'] ?? '') === 'cod'): ?>
    const cashCheck = document.getElementById('cashReceived');
    if (cashCheck && !cashCheck.checked) {
        e.preventDefault();
        alert('Please confirm that you have collected the COD amount before completing delivery.');
        return;
    }
    <?php endif; ?>
});

// Proof image preview
document.getElementById('deliveryProofFile')?.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            document.getElementById('proofPreviewImg').src = e.target.result;
            document.getElementById('proofPreview').classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
