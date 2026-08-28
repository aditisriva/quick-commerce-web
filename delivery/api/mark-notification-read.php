<?php
/**
 * AJAX Endpoint: Mark Notification(s) Read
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

$notifId = (int)($data['notification_id'] ?? 0);
$all     = !empty($data['all']);

if ($all) {
    $stmt = $pdo->prepare('UPDATE notifications SET is_read = 1 WHERE delivery_boy_id = ?');
    $stmt->execute([$deliveryBoyId]);
} elseif ($notifId > 0) {
    $stmt = $pdo->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND delivery_boy_id = ?');
    $stmt->execute([$notifId, $deliveryBoyId]);
}

// Return updated unread count
$stmtCount = $pdo->prepare('SELECT COUNT(*) FROM notifications WHERE delivery_boy_id = ? AND is_read = 0');
$stmtCount->execute([$deliveryBoyId]);
$unreadCount = (int)$stmtCount->fetchColumn();

echo json_encode([
    'success' => true,
    'message' => 'Notification status updated',
    'unread_count' => $unreadCount
]);
exit;
