<?php
require '../config/database.php';
require '../config/auth.php';
requireCustomerLogin();

$userId = getCurrentUserId();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security verification failed.';
    } else {
        $action = $_POST['action'] ?? '';
        try {
            $cart = $pdo->prepare('SELECT id FROM cart WHERE user_id = ?');
            $cart->execute([$userId]);
            $cartId = $cart->fetchColumn();
            if (!$cartId) {
                $pdo->prepare('INSERT INTO cart (user_id) VALUES (?)')->execute([$userId]);
                $cartId = $pdo->lastInsertId();
            }
            if ($action === 'clear') {
                $pdo->prepare('DELETE FROM cart_items WHERE cart_id = ?')->execute([$cartId]);
            } elseif ($action === 'remove') {
                $pdo->prepare('DELETE FROM cart_items WHERE id = ? AND cart_id = ?')->execute([(int) ($_POST['item_id'] ?? 0), $cartId]);
            } elseif ($action === 'update') {
                $quantity = max(0, (int) ($_POST['quantity'] ?? 0));
                $itemId = (int) ($_POST['item_id'] ?? 0);
                if ($quantity === 0) {
                    $pdo->prepare('DELETE FROM cart_items WHERE id = ? AND cart_id = ?')->execute([$itemId, $cartId]);
                } else {
                    $stmt = $pdo->prepare('UPDATE cart_items ci JOIN products p ON p.id = ci.product_id SET ci.quantity = ?, ci.price = p.selling_price WHERE ci.id = ? AND ci.cart_id = ? AND p.status = \'active\' AND p.stock >= ?');
                    $stmt->execute([$quantity, $itemId, $cartId, $quantity]);
                    if ($stmt->rowCount() === 0) {
                        $errors[] = 'Quantity exceeds available stock or the product is unavailable.';
                    }
                }
            }
        } catch (PDOException $exception) {
            error_log('Cart update error: ' . $exception->getMessage());
            $errors[] = 'Unable to update your cart.';
        }
    }
}

try {
    $stmt = $pdo->prepare('SELECT ci.id, ci.quantity, p.id AS product_id, p.name, p.brand, p.image, p.selling_price, p.stock FROM cart c JOIN cart_items ci ON ci.cart_id = c.id JOIN products p ON p.id = ci.product_id WHERE c.user_id = ? AND p.status = \'active\' ORDER BY ci.created_at DESC');
    $stmt->execute([$userId]);
    $items = $stmt->fetchAll();
} catch (PDOException $exception) {
    error_log('Cart load error: ' . $exception->getMessage());
    $items = [];
    $errors[] = 'Unable to load your cart.';
}
$subtotal = 0;
foreach ($items as &$item) {
    $item['line_total'] = (float) $item['selling_price'] * (int) $item['quantity'];
    $subtotal += $item['line_total'];
}
unset($item);
$deliveryFee = $subtotal > 0 && $subtotal < (float) getSetting('free_delivery_threshold', 500) ? (float) getSetting('delivery_fee', 40) : 0;
$tax = round($subtotal * ((float) getSetting('tax_rate', 5) / 100), 2);
$total = $subtotal + $deliveryFee + $tax;
$pageTitle = 'Cart | QuickCart';
require 'includes/header.php';
?>
<div class="container cart-wrap py-4">
    <div class="page-hero"><div class="breadcrumb">Home / Cart</div><h1 class="section-title mb-1">Your cart</h1><div class="section-subtitle mb-0"><?php echo count($items); ?> items in your basket</div></div>
    <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endforeach; ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <?php if ($items): foreach ($items as $item): ?>
                <div class="cart-item"><img src="<?php echo htmlspecialchars($item['image'] ?: 'https://via.placeholder.com/120'); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"><div class="flex-grow-1"><div class="d-flex justify-content-between"><div><div class="title"><?php echo htmlspecialchars($item['name']); ?></div><div class="text-muted small"><?php echo htmlspecialchars($item['brand'] ?? ''); ?></div></div><strong class="text-success">₹<?php echo number_format($item['line_total'], 2); ?></strong></div><form method="post" class="d-flex gap-2 align-items-center mt-3"><?php echo csrfTokenInput(); ?><input type="hidden" name="action" value="update"><input type="hidden" name="item_id" value="<?php echo (int) $item['id']; ?>"><input class="form-control" style="max-width:90px" type="number" name="quantity" min="0" max="<?php echo (int) $item['stock']; ?>" value="<?php echo (int) $item['quantity']; ?>"><button class="btn btn-outline-success btn-sm" type="submit">Update</button><button class="btn btn-outline-danger btn-sm" name="action" value="remove" type="submit">Remove</button></form></div></div>
            <?php endforeach; else: ?><div class="alert alert-info">Your cart is empty.</div><?php endif; ?>
        </div>
        <div class="col-lg-4"><div class="summary-card"><h4>Order summary</h4><ul class="summary-list"><li><span>Item total</span><strong>₹<?php echo number_format($subtotal, 2); ?></strong></li><li><span>Delivery charge</span><strong>₹<?php echo number_format($deliveryFee, 2); ?></strong></li><li><span>Taxes</span><strong>₹<?php echo number_format($tax, 2); ?></strong></li></ul><hr><div class="d-flex justify-content-between fw-bold fs-5"><span>Total</span><span>₹<?php echo number_format($total, 2); ?></span></div><?php if ($items): ?><a href="checkout.php" class="btn btn-success w-100 mt-3">Proceed to checkout</a><form method="post" class="mt-2"><?php echo csrfTokenInput(); ?><input type="hidden" name="action" value="clear"><button class="btn btn-outline-danger w-100" type="submit">Clear cart</button></form><?php endif; ?></div></div>
    </div>
</div>
<?php require 'includes/footer.php'; ?>