<?php
header('Content-Type: application/json');
require '../config/database.php';
require '../config/customer.php';

startSession();
if (!isUserLoggedIn()) { http_response_code(401); echo json_encode(['success' => false, 'message' => 'Please log in first.']); exit; }
$token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
if (!verifyCSRFToken($token)) { http_response_code(403); echo json_encode(['success' => false, 'message' => 'Invalid security token.']); exit; }
$userId = (int) getCurrentUserId();
$action = $_POST['action'] ?? '';
try {
    if ($action === 'wishlist_toggle') {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $product = $pdo->prepare("SELECT id FROM products WHERE id = ? AND status = 'active'"); $product->execute([$productId]);
        if (!$product->fetch()) throw new RuntimeException('Product is unavailable.');
        $existing = $pdo->prepare('SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?'); $existing->execute([$userId, $productId]);
        if ($existing->fetchColumn()) { $pdo->prepare('DELETE FROM wishlist WHERE user_id = ? AND product_id = ?')->execute([$userId, $productId]); $state = false; }
        else { $pdo->prepare('INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)')->execute([$userId, $productId]); $state = true; }
        echo json_encode(['success' => true, 'in_wishlist' => $state]); exit;
    }
    if ($action === 'wishlist_remove') {
        $pdo->prepare('DELETE FROM wishlist WHERE user_id = ? AND product_id = ?')->execute([$userId, (int) $_POST['product_id']]);
        echo json_encode(['success' => true]); exit;
    }
    if ($action === 'move_to_cart') {
        $productId = (int) $_POST['product_id']; $stmt = $pdo->prepare("SELECT id, selling_price, stock FROM products WHERE id = ? AND status = 'active'"); $stmt->execute([$productId]); $product = $stmt->fetch();
        if (!$product || (int) $product['stock'] < 1) throw new RuntimeException('Product is unavailable.');
        $cartId = customerCartId($pdo, $userId); $item = $pdo->prepare('SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?'); $item->execute([$cartId, $productId]); $row = $item->fetch();
        if ($row) $pdo->prepare('UPDATE cart_items SET quantity = ?, price = ? WHERE id = ?')->execute([min((int) $row['quantity'] + 1, (int) $product['stock']), $product['selling_price'], $row['id']]);
        else $pdo->prepare('INSERT INTO cart_items (cart_id, product_id, quantity, price) VALUES (?, ?, 1, ?)')->execute([$cartId, $productId, $product['selling_price']]);
        echo json_encode(['success' => true]); exit;
    }
    if ($action === 'mark_notification') {
        $pdo->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?')->execute([(int) $_POST['notification_id'], $userId]); echo json_encode(['success' => true]); exit;
    }
    if ($action === 'mark_all_notifications') {
        $pdo->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = ?')->execute([$userId]); echo json_encode(['success' => true]); exit;
    }
    throw new RuntimeException('Unknown action.');
} catch (Throwable $exception) {
    error_log('Customer action error: ' . $exception->getMessage()); http_response_code(422); echo json_encode(['success' => false, 'message' => $exception->getMessage()]);
}
