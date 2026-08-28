<?php
$pageTitle = 'Checkout | QuickCart';
require '../config/database.php';
require '../config/customer.php';
$userId = requireCustomerPage();
$errors = [];
$items = customerCartItems($pdo, $userId);
$couponCode = trim((string) ($_POST['coupon_code'] ?? $_SESSION['checkout_coupon'] ?? ''));
$couponResult = $couponCode !== '' ? calculateCoupon($pdo, $couponCode, $userId, customerTotals($pdo, $items)['subtotal']) : ['valid' => false, 'discount' => 0];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'place_order') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) $errors[] = 'Invalid security token.';
    $addressId = (int) ($_POST['address_id'] ?? 0);
    $paymentMethod = in_array($_POST['payment_method'] ?? '', ['cod', 'upi', 'card', 'wallet'], true) ? $_POST['payment_method'] : 'cod';
    if (!$items) $errors[] = 'Your cart is empty.';
    try {
        if (!$errors) {
            $pdo->beginTransaction();
            $address = $pdo->prepare('SELECT * FROM addresses WHERE id = ? AND user_id = ?'); $address->execute([$addressId, $userId]); $address = $address->fetch();
            if (!$address) throw new RuntimeException('Select a valid delivery address.');
            $items = customerCartItems($pdo, $userId, true);
            foreach ($items as $item) if ($item['status'] !== 'active' || (int) $item['quantity'] < 1 || (int) $item['quantity'] > (int) $item['stock']) throw new RuntimeException('A cart item is unavailable or exceeds stock.');
            $baseTotals = customerTotals($pdo, $items); $couponResult = $couponCode !== '' ? calculateCoupon($pdo, $couponCode, $userId, $baseTotals['subtotal']) : ['valid' => false, 'discount' => 0];
            if ($couponCode !== '' && !$couponResult['valid']) throw new RuntimeException($couponResult['message']);
            $totals = customerTotals($pdo, $items, $couponResult);
            if ($totals['subtotal'] < (float) $totals['settings']['minimum_order']) throw new RuntimeException('Minimum order is ₹' . number_format($totals['settings']['minimum_order'], 2) . '.');
            $orderNumber = generateOrderNumber(); $estimated = date('Y-m-d H:i:s', time() + ((int) $totals['settings']['estimated_delivery_time'] * 60));
            $order = $pdo->prepare('INSERT INTO orders (order_number,user_id,address_id,coupon_id,subtotal,discount,delivery_fee,tax,total,payment_method,payment_status,order_status,estimated_delivery_time) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
            $order->execute([$orderNumber,$userId,$addressId,$couponResult['valid'] ? $couponResult['coupon']['id'] : null,$totals['subtotal'],$totals['discount'],$totals['delivery_fee'],$totals['tax'],$totals['total'],$paymentMethod,$paymentMethod === 'cod' ? 'pending' : 'paid','pending',$estimated]);
            $orderId = (int) $pdo->lastInsertId();
            foreach ($items as $item) {
                $pdo->prepare('INSERT INTO order_items (order_id,product_id,product_name,price,quantity,total) VALUES (?,?,?,?,?,?)')->execute([$orderId,$item['product_id'],$item['name'],$item['selling_price'],$item['quantity'],$item['selling_price'] * $item['quantity']]);
                $newStock = (int) $item['stock'] - (int) $item['quantity']; $pdo->prepare('UPDATE products SET stock = ? WHERE id = ?')->execute([$newStock,$item['product_id']]);
                $pdo->prepare('INSERT INTO inventory_history (product_id,previous_stock,quantity_removed,new_stock,reason) VALUES (?,?,?,?,?)')->execute([$item['product_id'],$item['stock'],$item['quantity'],$newStock,'Customer order ' . $orderNumber]);
            }
            $transactionId = $paymentMethod === 'cod' ? null : 'TEST-' . strtoupper(bin2hex(random_bytes(5)));
            $pdo->prepare('INSERT INTO payments (order_id,user_id,transaction_id,amount,payment_method,status) VALUES (?,?,?,?,?,?)')->execute([$orderId,$userId,$transactionId,$totals['total'],$paymentMethod,$paymentMethod === 'cod' ? 'pending' : 'paid']);
            $pdo->prepare("INSERT INTO order_status_history (order_id,status,comment) VALUES (?, 'pending', 'Order placed by customer')")->execute([$orderId]);
            $pdo->prepare("INSERT INTO notifications (user_id,title,message,type) VALUES (?, 'Order placed', ?, 'order')")->execute([$userId, 'Your order ' . $orderNumber . ' has been placed.']);
            foreach ($pdo->query("SELECT id FROM admins WHERE status = 'active'")->fetchAll() as $admin) $pdo->prepare("INSERT INTO notifications (admin_id,title,message,type) VALUES (?, 'New order', ?, 'order')")->execute([$admin['id'], 'New customer order ' . $orderNumber . ' received.']);
            if ($couponResult['valid']) $pdo->prepare('INSERT INTO coupon_usage (coupon_id,user_id,order_id,discount_amount) VALUES (?,?,?,?)')->execute([$couponResult['coupon']['id'],$userId,$orderId,$totals['discount']]);
            $pdo->prepare('DELETE FROM cart_items WHERE cart_id = ?')->execute([customerCartId($pdo, $userId, false)]);
            $pdo->commit(); unset($_SESSION['checkout_coupon']); header('Location: order-success.php?order_id=' . $orderId); exit;
        }
    } catch (Throwable $exception) { if ($pdo->inTransaction()) $pdo->rollBack(); error_log('Order placement error: ' . $exception->getMessage()); $errors[] = $exception->getMessage(); }
}
$addressesStmt = $pdo->prepare('SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC'); $addressesStmt->execute([$userId]); $addresses = $addressesStmt->fetchAll();
$totals = customerTotals($pdo, $items, $couponResult['valid'] ? $couponResult : null);
require 'includes/header.php';
?>
<div class="container py-4"><div class="page-hero"><div class="breadcrumb">Cart / Checkout</div><h1 class="section-title mb-1">Checkout</h1><div class="section-subtitle mb-0">Review your order and confirm delivery details</div></div><?php foreach ($errors as $error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endforeach; ?><form method="post"><input type="hidden" name="action" value="place_order"><?php echo csrfTokenInput(); ?><div class="row g-4"><div class="col-lg-8"><div class="checkout-card"><h4 class="mb-3">Delivery address</h4><?php foreach ($addresses as $address): ?><div class="address-card mb-2"><label><input type="radio" name="address_id" value="<?php echo (int) $address['id']; ?>" <?php echo $address['is_default'] ? 'checked' : ''; ?> required> <strong><?php echo htmlspecialchars($address['full_name']); ?></strong> <?php echo htmlspecialchars(implode(', ', array_filter([$address['house'],$address['street'],$address['area'],$address['city'],$address['state'],$address['pincode']]))); ?></label></div><?php endforeach; ?><a class="btn btn-light mt-2" href="addresses.php">Manage addresses</a></div><div class="checkout-card"><h4 class="mb-3">Payment</h4><?php foreach (['upi'=>'UPI (test payment)','card'=>'Card (test payment)','wallet'=>'Wallet (test payment)','cod'=>'Cash on Delivery'] as $value => $label): ?><div class="payment-option"><input class="form-check-input" type="radio" name="payment_method" value="<?php echo $value; ?>" <?php echo $value === 'cod' ? 'checked' : ''; ?>><label class="form-check-label ms-2"><?php echo $label; ?></label></div><?php endforeach; ?></div></div><div class="col-lg-4"><div class="summary-card"><h4 class="mb-3">Order summary</h4><ul class="summary-list"><li><span>Subtotal</span><strong>₹<?php echo number_format($totals['subtotal'],2); ?></strong></li><li><span>Discount</span><strong>-₹<?php echo number_format($totals['discount'],2); ?></strong></li><li><span>Delivery fee</span><strong>₹<?php echo number_format($totals['delivery_fee'],2); ?></strong></li><li><span>Tax</span><strong>₹<?php echo number_format($totals['tax'],2); ?></strong></li></ul><hr><div class="d-flex justify-content-between fw-bold fs-5"><span>Total</span><span class="text-success">₹<?php echo number_format($totals['total'],2); ?></span></div><button class="btn btn-success w-100 mt-3" type="submit" <?php echo !$items || !$addresses ? 'disabled' : ''; ?>>Place Order</button></div></div></div></form></div><?php require 'includes/footer.php'; ?>