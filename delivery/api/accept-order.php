<?php
/**
 * AJAX Endpoint: Accept Assigned Order
 */
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

startSession();

if (!isDeliveryBoyLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$deliveryBoyId = $_SESSION['delivery_boy_id'];
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true) ?: $_POST;

$csrf = $data['csrf_token'] ?? '';
if (!verifyCSRFToken($csrf)) {
    echo json_encode(['success' => false, 'message' => 'Invalid security token']);
    exit;
}

$orderId = (int)($data['order_id'] ?? 0);
if (!$orderId) {
    echo json_encode(['success' => false, 'message' => 'Invalid order ID']);
    exit;
}

try {
    $pdo->beginTransaction();

    // Verify order is assigned to this delivery boy and in ready_for_pickup or preparing status
    $stmt = $pdo->prepare(
        'SELECT id, order_status, user_id FROM orders 
         WHERE id = ? AND delivery_boy_id = ? FOR UPDATE'
    );
    $stmt->execute([$orderId, $deliveryBoyId]);
    $order = $stmt->fetch();

    if (!$order) {
        throw new Exception('Order not found or not assigned to you.');
    }

    if (!in_array($order['order_status'], ['preparing', 'ready_for_pickup'])) {
        throw new Exception('Order cannot be accepted in its current status: ' . $order['order_status']);
    }

    // Set order status to ready_for_pickup if it was preparing, record accepted timestamp
    $pdo->prepare(
        "UPDATE orders SET accepted_at = NOW(), order_status = 'ready_for_pickup', updated_at = NOW() WHERE id = ?"
    )->execute([$orderId]);

    // Set delivery boy availability to busy
    $pdo->prepare("UPDATE delivery_boys SET availability = 'busy' WHERE id = ?")->execute([$deliveryBoyId]);

    // Log history
    $hist = $pdo->prepare(
        "INSERT INTO order_status_history (order_id, status, comment, updated_by) VALUES (?, 'ready_for_pickup', 'Order accepted by delivery boy', ?)"
    );
    $hist->execute([$orderId, $deliveryBoyId]);

    $pdo->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Order accepted successfully!',
        'order_id' => $orderId
    ]);
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}
