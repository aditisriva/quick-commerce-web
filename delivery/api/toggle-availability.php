<?php
/**
 * AJAX Endpoint: Toggle Delivery Boy Availability (online/offline)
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

$requestedStatus = strtolower(trim($data['status'] ?? ''));

// Check if currently busy with active delivery
$stmtAct = $pdo->prepare(
    "SELECT id FROM orders 
     WHERE delivery_boy_id = ? AND order_status IN ('ready_for_pickup','picked_up','out_for_delivery') LIMIT 1"
);
$stmtAct->execute([$deliveryBoyId]);
$hasActiveOrder = (bool)$stmtAct->fetch();

if ($hasActiveOrder && $requestedStatus === 'offline') {
    echo json_encode([
        'success' => false, 
        'message' => 'Cannot go offline while you have an active assigned delivery.'
    ]);
    exit;
}

if (!in_array($requestedStatus, ['online', 'offline'])) {
    // Default toggle
    $stmtCur = $pdo->prepare('SELECT availability FROM delivery_boys WHERE id = ?');
    $stmtCur->execute([$deliveryBoyId]);
    $current = $stmtCur->fetchColumn() ?: 'offline';
    $requestedStatus = ($current === 'online') ? 'offline' : 'online';
}

$stmtUpd = $pdo->prepare('UPDATE delivery_boys SET availability = ?, updated_at = NOW() WHERE id = ?');
$stmtUpd->execute([$requestedStatus, $deliveryBoyId]);

echo json_encode([
    'success' => true,
    'message' => 'Status updated to ' . ucfirst($requestedStatus),
    'availability' => $requestedStatus
]);
exit;
