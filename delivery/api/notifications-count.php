<?php
/**
 * AJAX Endpoint: Get Unread Notification Count
 */
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

startSession();

if (!isDeliveryBoyLoggedIn()) {
    echo json_encode(['success' => false, 'unread_count' => 0]);
    exit;
}

$deliveryBoyId = $_SESSION['delivery_boy_id'];

$stmt = $pdo->prepare('SELECT COUNT(*) FROM notifications WHERE delivery_boy_id = ? AND is_read = 0');
$stmt->execute([$deliveryBoyId]);
$count = (int)$stmt->fetchColumn();

echo json_encode([
    'success' => true,
    'unread_count' => $count
]);
exit;
