<?php
require_once __DIR__ . '/auth.php';

function requireCustomerPage(): int
{
    requireCustomerLogin();
    return (int) getCurrentUserId();
}

function customerCartId(PDO $pdo, int $userId, bool $create = true): ?int
{
    $stmt = $pdo->prepare('SELECT id FROM cart WHERE user_id = ?');
    $stmt->execute([$userId]);
    $cartId = $stmt->fetchColumn();
    if (!$cartId && $create) {
        $pdo->prepare('INSERT INTO cart (user_id) VALUES (?)')->execute([$userId]);
        $cartId = $pdo->lastInsertId();
    }
    return $cartId ? (int) $cartId : null;
}

function customerCartItems(PDO $pdo, int $userId, bool $lock = false): array
{
    $cartId = customerCartId($pdo, $userId, false);
    if (!$cartId) return [];
    $locking = $lock ? ' FOR UPDATE' : '';
    $stmt = $pdo->prepare("SELECT ci.id, ci.product_id, ci.quantity, p.name, p.brand, p.image, p.selling_price, p.mrp, p.stock, p.tax, p.status
        FROM cart_items ci JOIN products p ON p.id = ci.product_id WHERE ci.cart_id = ?$locking");
    $stmt->execute([$cartId]);
    return $stmt->fetchAll();
}

function customerSettings(PDO $pdo): array
{
    $settings = [];
    try {
        $rows = $pdo->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
        foreach ($rows as $row) $settings[$row['setting_key']] = $row['setting_value'];
    } catch (PDOException $exception) {
        error_log('Settings load error: ' . $exception->getMessage());
    }
    return $settings + [
        'delivery_fee' => '40', 'free_delivery_threshold' => '500',
        'minimum_order' => '100', 'tax_rate' => '5', 'estimated_delivery_time' => '15'
    ];
}

function calculateCoupon(PDO $pdo, string $code, int $userId, float $subtotal): array
{
    $stmt = $pdo->prepare("SELECT c.*, (SELECT COUNT(*) FROM coupon_usage u WHERE u.coupon_id = c.id) AS total_used,
        (SELECT COUNT(*) FROM coupon_usage u WHERE u.coupon_id = c.id AND u.user_id = ?) AS user_used
        FROM coupons c WHERE UPPER(c.code) = UPPER(?) LIMIT 1");
    $stmt->execute([$userId, trim($code)]);
    $coupon = $stmt->fetch();
    if (!$coupon) return ['valid' => false, 'message' => 'Invalid coupon code.'];
    $now = date('Y-m-d H:i:s');
    if ($coupon['status'] !== 'active' || $now < $coupon['start_date'] || $now > $coupon['expiry_date']) return ['valid' => false, 'message' => 'This coupon is not currently valid.'];
    if ($subtotal < (float) $coupon['minimum_order']) return ['valid' => false, 'message' => 'Minimum order for this coupon is ₹' . number_format($coupon['minimum_order'], 2) . '.'];
    if ($coupon['usage_limit'] !== null && (int) $coupon['total_used'] >= (int) $coupon['usage_limit']) return ['valid' => false, 'message' => 'This coupon usage limit has been reached.'];
    if ($coupon['per_user_limit'] !== null && (int) $coupon['user_used'] >= (int) $coupon['per_user_limit']) return ['valid' => false, 'message' => 'You have already used this coupon the maximum number of times.'];
    $discount = $coupon['discount_type'] === 'percentage' ? $subtotal * ((float) $coupon['discount_value'] / 100) : (float) $coupon['discount_value'];
    if ($coupon['maximum_discount'] !== null) $discount = min($discount, (float) $coupon['maximum_discount']);
    return ['valid' => true, 'coupon' => $coupon, 'discount' => max(0, min($discount, $subtotal)), 'message' => 'Coupon applied.'];
}

function customerTotals(PDO $pdo, array $items, ?array $coupon = null): array
{
    $settings = customerSettings($pdo);
    $subtotal = 0;
    $tax = 0;
    foreach ($items as $item) {
        $subtotal += (float) $item['selling_price'] * (int) $item['quantity'];
        $tax += (float) $item['selling_price'] * (int) $item['quantity'] * ((float) ($item['tax'] ?? $settings['tax_rate']) / 100);
    }
    $discount = $coupon ? (float) ($coupon['discount'] ?? 0) : 0;
    $deliveryFee = $subtotal > 0 && $subtotal < (float) $settings['free_delivery_threshold'] ? (float) $settings['delivery_fee'] : 0;
    $tax = round($tax, 2);
    return ['subtotal' => round($subtotal, 2), 'discount' => round(min($discount, $subtotal), 2), 'delivery_fee' => $deliveryFee, 'tax' => $tax, 'total' => round(max(0, $subtotal - $discount + $deliveryFee + $tax), 2), 'settings' => $settings];
}

function validOrderTransition(string $from, string $to): bool
{
    if ($to === 'cancelled') return in_array($from, ['pending', 'confirmed', 'preparing'], true);
    $flow = ['pending', 'confirmed', 'preparing', 'ready_for_pickup', 'picked_up', 'out_for_delivery', 'delivered'];
    $fromIndex = array_search($from, $flow, true);
    $toIndex = array_search($to, $flow, true);
    return $fromIndex !== false && $toIndex === $fromIndex + 1;
}

function uploadCustomerImage(array $file, string $directory): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || ($file['size'] ?? 0) > 2 * 1024 * 1024) throw new RuntimeException('Image must be smaller than 2 MB.');
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime]) || !@getimagesize($file['tmp_name'])) throw new RuntimeException('Only JPG, PNG, and WEBP images are allowed.');
    if (!is_dir($directory)) mkdir($directory, 0755, true);
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . DIRECTORY_SEPARATOR . $name)) throw new RuntimeException('Unable to save image.');
    return $name;
}
