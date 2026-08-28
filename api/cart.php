<?php
header('Content-Type: application/json');
require '../config/database.php';
require '../config/auth.php';

startSession();
if (!isUserLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in first.']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCSRFToken($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$productId = (int) ($_POST['product_id'] ?? 0);
if ($productId < 1) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid product.']);
    exit;
}

try {
    $pdo->beginTransaction();
    $product = $pdo->prepare("SELECT id, selling_price, stock FROM products WHERE id = ? AND status = 'active' FOR UPDATE");
    $product->execute([$productId]);
    $productRow = $product->fetch();
    if (!$productRow || (int) $productRow['stock'] < 1) {
        throw new RuntimeException('Product is unavailable or out of stock.');
    }

    $cart = $pdo->prepare('SELECT id FROM cart WHERE user_id = ?');
    $cart->execute([getCurrentUserId()]);
    $cartId = $cart->fetchColumn();
    if (!$cartId) {
        $pdo->prepare('INSERT INTO cart (user_id) VALUES (?)')->execute([getCurrentUserId()]);
        $cartId = $pdo->lastInsertId();
    }

    $item = $pdo->prepare('SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ? FOR UPDATE');
    $item->execute([$cartId, $productId]);
    $itemRow = $item->fetch();
    $newQuantity = ($itemRow ? (int) $itemRow['quantity'] : 0) + 1;
    if ($newQuantity > (int) $productRow['stock']) {
        throw new RuntimeException('Requested quantity exceeds available stock.');
    }
    if ($itemRow) {
        $update = $pdo->prepare('UPDATE cart_items SET quantity = ?, price = ? WHERE id = ?');
        $update->execute([$newQuantity, $productRow['selling_price'], $itemRow['id']]);
    } else {
        $insert = $pdo->prepare('INSERT INTO cart_items (cart_id, product_id, quantity, price) VALUES (?, ?, 1, ?)');
        $insert->execute([$cartId, $productId, $productRow['selling_price']]);
    }
    $pdo->commit();
    echo json_encode(['success' => true, 'quantity' => $newQuantity]);
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Add to cart error: ' . $exception->getMessage());
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => $exception->getMessage()]);
}
