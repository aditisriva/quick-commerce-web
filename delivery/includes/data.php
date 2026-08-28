<?php
/**
 * Delivery Boy Panel — Data Helper
 * All dynamic data is fetched from the database using the central PDO connection.
 * Static arrays are kept only for navigation and FAQ content.
 */

// ----------------------------------------------------------------
// DATABASE HELPER FUNCTIONS
// ----------------------------------------------------------------

/**
 * Get the currently logged-in delivery boy's full record.
 */
function getDeliveryBoy() {
    global $pdo;
    $id = $_SESSION['delivery_boy_id'] ?? null;
    if (!$id) return null;
    $stmt = $pdo->prepare(
        'SELECT id, name, email, phone, profile_image, employee_id,
                vehicle_type, vehicle_number, license_number,
                status, availability, created_at
         FROM delivery_boys WHERE id = ? LIMIT 1'
    );
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Get unread notification count for the logged-in delivery boy.
 */
function getUnreadNotificationCount() {
    global $pdo;
    $id = $_SESSION['delivery_boy_id'] ?? null;
    if (!$id) return 0;
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM notifications WHERE delivery_boy_id = ? AND is_read = 0'
    );
    $stmt->execute([$id]);
    return (int) $stmt->fetchColumn();
}

/**
 * Get orders assigned to the logged-in delivery boy.
 * @param string|null $statusFilter – e.g. 'ready_for_pickup', 'picked_up', etc.
 */
function getDeliveryOrders($statusFilter = null) {
    global $pdo;
    $id = $_SESSION['delivery_boy_id'] ?? null;
    if (!$id) return [];

    $allowedStatuses = ['pending','confirmed','preparing','ready_for_pickup',
                        'picked_up','out_for_delivery','delivered','cancelled'];

    $sql = 'SELECT o.id, o.order_number, o.order_status, o.payment_method,
                   o.payment_status, o.total, o.created_at, o.estimated_delivery_time,
                   o.accepted_at, o.picked_up_at, o.delivered_at,
                   u.name AS customer_name, u.phone AS customer_phone,
                   a.full_name AS addr_name, a.house, a.street, a.area,
                   a.city, a.state, a.pincode, a.landmark,
                   (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
            FROM orders o
            JOIN users u ON o.user_id = u.id
            LEFT JOIN addresses a ON o.address_id = a.id
            WHERE o.delivery_boy_id = ?';
    $params = [$id];

    if ($statusFilter && in_array($statusFilter, $allowedStatuses)) {
        $sql .= ' AND o.order_status = ?';
        $params[] = $statusFilter;
    }

    $sql .= ' ORDER BY o.created_at DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get a single order — ONLY if it belongs to the logged-in delivery boy.
 */
function getDeliveryOrderById($orderId) {
    global $pdo;
    $id = $_SESSION['delivery_boy_id'] ?? null;
    if (!$id || !$orderId) return null;

    $stmt = $pdo->prepare(
        'SELECT o.*, u.name AS customer_name, u.phone AS customer_phone,
                a.full_name AS addr_name, a.house, a.street, a.area,
                a.city, a.state, a.pincode, a.landmark
         FROM orders o
         JOIN users u ON o.user_id = u.id
         LEFT JOIN addresses a ON o.address_id = a.id
         WHERE o.id = ? AND o.delivery_boy_id = ? LIMIT 1'
    );
    $stmt->execute([$orderId, $id]);
    return $stmt->fetch() ?: null;
}

/**
 * Get items for a given order.
 */
function getOrderItems($orderId) {
    global $pdo;
    $stmt = $pdo->prepare(
        'SELECT oi.product_name, oi.quantity, oi.price, oi.total
         FROM order_items oi WHERE oi.order_id = ?'
    );
    $stmt->execute([$orderId]);
    return $stmt->fetchAll();
}

/**
 * Get order status history.
 */
function getOrderStatusHistory($orderId) {
    global $pdo;
    $stmt = $pdo->prepare(
        'SELECT status, comment, created_at
         FROM order_status_history WHERE order_id = ? ORDER BY created_at ASC'
    );
    $stmt->execute([$orderId]);
    return $stmt->fetchAll();
}

/**
 * Get the active order (picked_up or out_for_delivery) for the logged-in delivery boy.
 */
function getActiveOrder() {
    global $pdo;
    $id = $_SESSION['delivery_boy_id'] ?? null;
    if (!$id) return null;

    $stmt = $pdo->prepare(
        'SELECT o.*, u.name AS customer_name, u.phone AS customer_phone,
                a.full_name AS addr_name, a.house, a.street, a.area,
                a.city, a.state, a.pincode, a.landmark
         FROM orders o
         JOIN users u ON o.user_id = u.id
         LEFT JOIN addresses a ON o.address_id = a.id
         WHERE o.delivery_boy_id = ?
           AND o.order_status IN (\'ready_for_pickup\',\'picked_up\',\'out_for_delivery\')
         ORDER BY o.updated_at DESC LIMIT 1'
    );
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

/**
 * Get notifications for the logged-in delivery boy.
 */
function getNotifications($limit = 50) {
    global $pdo;
    $id = $_SESSION['delivery_boy_id'] ?? null;
    if (!$id) return [];
    $stmt = $pdo->prepare(
        'SELECT id, title, message, type, is_read, created_at
         FROM notifications WHERE delivery_boy_id = ?
         ORDER BY created_at DESC LIMIT ?'
    );
    $stmt->execute([$id, $limit]);
    return $stmt->fetchAll();
}

/**
 * Get delivery history (delivered + cancelled) with optional date filter.
 */
function getDeliveryHistory($dateFilter = 'all') {
    global $pdo;
    $id = $_SESSION['delivery_boy_id'] ?? null;
    if (!$id) return [];

    $sql = 'SELECT o.id, o.order_number, o.order_status, o.payment_status,
                   o.total, o.created_at, o.delivered_at,
                   u.name AS customer_name,
                   COALESCE(de.total_earning, 0) AS earnings
            FROM orders o
            JOIN users u ON o.user_id = u.id
            LEFT JOIN delivery_earnings de ON de.order_id = o.id
            WHERE o.delivery_boy_id = ?
              AND o.order_status IN (\'delivered\',\'cancelled\')';
    $params = [$id];

    $now = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-1 day'));
    $weekStart = date('Y-m-d', strtotime('monday this week'));
    $monthStart = date('Y-m-01');

    switch ($dateFilter) {
        case 'today':
            $sql .= ' AND DATE(o.created_at) = ?';
            $params[] = $now;
            break;
        case 'yesterday':
            $sql .= ' AND DATE(o.created_at) = ?';
            $params[] = $yesterday;
            break;
        case 'week':
            $sql .= ' AND DATE(o.created_at) >= ?';
            $params[] = $weekStart;
            break;
        case 'month':
            $sql .= ' AND DATE(o.created_at) >= ?';
            $params[] = $monthStart;
            break;
    }

    $sql .= ' ORDER BY o.created_at DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get earnings summary for the logged-in delivery boy.
 */
function getEarningsSummary() {
    global $pdo;
    $id = $_SESSION['delivery_boy_id'] ?? null;
    if (!$id) return ['today' => 0, 'week' => 0, 'month' => 0, 'total' => 0];

    $now   = date('Y-m-d');
    $week  = date('Y-m-d', strtotime('monday this week'));
    $month = date('Y-m-01');

    $stmt = $pdo->prepare(
        'SELECT
            SUM(CASE WHEN DATE(created_at) = ? THEN total_earning ELSE 0 END) AS today,
            SUM(CASE WHEN DATE(created_at) >= ? THEN total_earning ELSE 0 END) AS week,
            SUM(CASE WHEN DATE(created_at) >= ? THEN total_earning ELSE 0 END) AS month,
            SUM(total_earning) AS total
         FROM delivery_earnings WHERE delivery_boy_id = ?'
    );
    $stmt->execute([$now, $week, $month, $id]);
    $row = $stmt->fetch();
    return [
        'today' => (float)($row['today'] ?? 0),
        'week'  => (float)($row['week']  ?? 0),
        'month' => (float)($row['month'] ?? 0),
        'total' => (float)($row['total'] ?? 0),
    ];
}

/**
 * Get per-delivery earnings list.
 */
function getEarningsList($limit = 20) {
    global $pdo;
    $id = $_SESSION['delivery_boy_id'] ?? null;
    if (!$id) return [];
    $stmt = $pdo->prepare(
        'SELECT de.id, de.base_earning, de.bonus, de.total_earning, de.created_at,
                o.order_number, u.name AS customer_name
         FROM delivery_earnings de
         JOIN orders o ON de.order_id = o.id
         JOIN users u ON o.user_id = u.id
         WHERE de.delivery_boy_id = ?
         ORDER BY de.created_at DESC LIMIT ?'
    );
    $stmt->execute([$id, $limit]);
    return $stmt->fetchAll();
}

/**
 * Get dashboard statistics for the logged-in delivery boy.
 */
function getDashboardStats() {
    global $pdo;
    $id = $_SESSION['delivery_boy_id'] ?? null;
    if (!$id) return [];

    $today = date('Y-m-d');
    $stmt = $pdo->prepare(
        'SELECT
            SUM(CASE WHEN DATE(created_at) = ? THEN 1 ELSE 0 END) AS today_total,
            SUM(CASE WHEN order_status = \'delivered\' AND DATE(created_at) = ? THEN 1 ELSE 0 END) AS today_completed,
            SUM(CASE WHEN order_status IN (\'ready_for_pickup\',\'picked_up\',\'out_for_delivery\') THEN 1 ELSE 0 END) AS pending,
            SUM(CASE WHEN order_status = \'cancelled\' AND DATE(created_at) = ? THEN 1 ELSE 0 END) AS today_cancelled
         FROM orders WHERE delivery_boy_id = ?'
    );
    $stmt->execute([$today, $today, $today, $id]);
    $stats = $stmt->fetch();

    // Today's earnings
    $estmt = $pdo->prepare(
        'SELECT COALESCE(SUM(total_earning), 0) FROM delivery_earnings
         WHERE delivery_boy_id = ? AND DATE(created_at) = ?'
    );
    $estmt->execute([$id, $today]);
    $stats['today_earnings'] = (float) $estmt->fetchColumn();

    return $stats;
}

/**
 * Build a full delivery address string from address columns.
 */
function buildAddress($row) {
    $parts = array_filter([
        $row['house'] ?? null,
        $row['street'] ?? null,
        $row['area'] ?? null,
        $row['city'] ?? null,
        $row['state'] ?? null,
        $row['pincode'] ?? null,
    ]);
    return implode(', ', $parts) ?: 'Address not available';
}

/**
 * Get badge CSS class for a given order status string.
 */
function statusBadgeClass($status) {
    $map = [
        'pending'          => 'status-new',
        'confirmed'        => 'status-accepted',
        'preparing'        => 'status-accepted',
        'ready_for_pickup' => 'status-accepted',
        'picked_up'        => 'status-picked',
        'out_for_delivery' => 'status-out',
        'delivered'        => 'status-delivered',
        'cancelled'        => 'status-cancelled',
    ];
    return $map[$status] ?? 'status-new';
}

/**
 * Human-readable status label.
 */
function statusLabel($status) {
    $map = [
        'pending'          => 'Pending',
        'confirmed'        => 'Confirmed',
        'preparing'        => 'Preparing',
        'ready_for_pickup' => 'Ready for Pickup',
        'picked_up'        => 'Picked Up',
        'out_for_delivery' => 'Out for Delivery',
        'delivered'        => 'Delivered',
        'cancelled'        => 'Cancelled',
    ];
    return $map[$status] ?? ucfirst(str_replace('_', ' ', $status));
}

/**
 * Format currency.
 */
function formatCurrency($amount) {
    return '₹' . number_format((float)$amount, 2);
}

/**
 * Get delivery boy settings.
 */
function getDeliveryBoySettings() {
    global $pdo;
    $id = $_SESSION['delivery_boy_id'] ?? null;
    if (!$id) return [];
    $stmt = $pdo->prepare(
        'SELECT * FROM delivery_boy_settings WHERE delivery_boy_id = ? LIMIT 1'
    );
    $stmt->execute([$id]);
    $s = $stmt->fetch();
    if (!$s) {
        // Return defaults
        return ['auto_accept'=>1,'route_alerts'=>1,'night_mode'=>0,'sound'=>'gentle','language'=>'en'];
    }
    return $s;
}

/**
 * Create an order status history record.
 */
function addStatusHistory($orderId, $status, $comment = '', $updatedBy = null) {
    global $pdo;
    $stmt = $pdo->prepare(
        'INSERT INTO order_status_history (order_id, status, comment, updated_by)
         VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$orderId, $status, $comment, $updatedBy]);
}

/**
 * Create a notification for a user (customer).
 */
function notifyUser($userId, $title, $message, $type = 'order') {
    global $pdo;
    $stmt = $pdo->prepare(
        'INSERT INTO notifications (user_id, title, message, type)
         VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$userId, $title, $message, $type]);
}

/**
 * Create a notification for a delivery boy.
 */
function notifyDeliveryBoy($deliveryBoyId, $title, $message, $type = 'assignment') {
    global $pdo;
    $stmt = $pdo->prepare(
        'INSERT INTO notifications (delivery_boy_id, title, message, type)
         VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$deliveryBoyId, $title, $message, $type]);
}

// ----------------------------------------------------------------
// STATIC ARRAYS (navigation, FAQs — no DB needed)
// ----------------------------------------------------------------

$currentPage = basename($_SERVER['PHP_SELF'] ?? 'dashboard.php');
$deliveryNav = [
    ['label' => 'Dashboard',     'link' => 'dashboard.php',     'icon' => 'bi-grid-1x2'],
    ['label' => 'Orders',        'link' => 'orders.php',        'icon' => 'bi-bag-check'],
    ['label' => 'Active Delivery','link' => 'active-delivery.php','icon' => 'bi-geo-alt'],
    ['label' => 'History',       'link' => 'history.php',       'icon' => 'bi-clock-history'],
    ['label' => 'Earnings',      'link' => 'earnings.php',      'icon' => 'bi-currency-rupee'],
    ['label' => 'Notifications', 'link' => 'notifications.php', 'icon' => 'bi-bell'],
    ['label' => 'Profile',       'link' => 'profile.php',       'icon' => 'bi-person-circle'],
    ['label' => 'Settings',      'link' => 'settings.php',      'icon' => 'bi-gear'],
    ['label' => 'Help & Support','link' => 'help.php',          'icon' => 'bi-question-circle'],
    ['label' => 'Logout',        'link' => 'logout.php',        'icon' => 'bi-box-arrow-left'],
];

$mobileNav = [
    ['label' => 'Home',     'link' => 'dashboard.php',      'icon' => 'bi-house'],
    ['label' => 'Orders',   'link' => 'orders.php',         'icon' => 'bi-bag-check'],
    ['label' => 'Active',   'link' => 'active-delivery.php','icon' => 'bi-geo-alt'],
    ['label' => 'Earnings', 'link' => 'earnings.php',       'icon' => 'bi-wallet2'],
    ['label' => 'Profile',  'link' => 'profile.php',        'icon' => 'bi-person'],
];

$helpFaqs = [
    'How do I accept an order?'          => 'Open the Orders page, review the details, and tap Accept Order on the new assignment.',
    'How do I update delivery status?'   => 'Use the order details screen and choose the appropriate next step from the action buttons.',
    'What if the customer is unavailable?' => 'Call the customer or leave a delivery note. You can report the issue using the help form.',
    'What if an item is missing?'        => 'Report the issue using the support form and notify the customer before proceeding.',
    'How are earnings calculated?'       => 'Base earnings per delivery are credited automatically after successful delivery confirmation.',
    'How do I report an issue?'          => 'Use the Help & Support menu and submit a ticket with the order ID and description.',
];

$serviceIssues = [
    'Order related issue',
    'Customer unreachable',
    'Missing item',
    'Wrong address',
    'Payment problem',
    'App issue',
    'Other',
];
?>
