<?php
/**
 * Authentication Helper Functions
 * Used by Customer, Admin, and Delivery Boy
 */

/**
 * Start secure session
 */
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
        // Set secure session options
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS
    }
}

/**
 * Check if user is logged in
 */
function isUserLoggedIn() {
    startSession();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if admin is logged in
 */
function isAdminLoggedIn() {
    startSession();
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Check if delivery boy is logged in
 */
function isDeliveryBoyLoggedIn() {
    startSession();
    return isset($_SESSION['delivery_boy_id']) && !empty($_SESSION['delivery_boy_id']);
}

/**
 * Check if any user is logged in
 */
function isLoggedIn() {
    return isUserLoggedIn() || isAdminLoggedIn() || isDeliveryBoyLoggedIn();
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    startSession();
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current admin ID
 */
function getCurrentAdminId() {
    startSession();
    return $_SESSION['admin_id'] ?? null;
}

/**
 * Get current delivery boy ID
 */
function getCurrentDeliveryBoyId() {
    startSession();
    return $_SESSION['delivery_boy_id'] ?? null;
}

/**
 * Get current role
 */
function getCurrentRole() {
    startSession();
    if (isAdminLoggedIn()) {
        return 'admin';
    } elseif (isDeliveryBoyLoggedIn()) {
        return 'delivery_boy';
    } elseif (isUserLoggedIn()) {
        return 'customer';
    }
    return null;
}

/**
 * Redirect to login based on user type
 */
function redirectToLogin() {
    $role = getCurrentRole();
    
    if ($role === 'admin') {
        header('Location: /admin/login.php');
    } elseif ($role === 'delivery_boy') {
        header('Location: /delivery/login.php');
    } else {
        header('Location: /customer/login.php');
    }
    exit;
}

/**
 * Require customer login
 */
function requireCustomerLogin() {
    startSession();
    if (!isUserLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit;
    }
}

/**
 * Require admin login
 */
function requireAdminLogin() {
    startSession();
    if (!isAdminLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit;
    }
}

/**
 * Require delivery boy login
 */
function requireDeliveryBoyLogin() {
    startSession();
    if (!isDeliveryBoyLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit;
    }
}

/**
 * Require super admin role
 */
function requireSuperAdmin() {
    startSession();
    if (!isAdminLoggedIn() || $_SESSION['admin_role'] !== 'super_admin') {
        http_response_code(403);
        die('Access Denied');
    }
}

/**
 * Login user
 */
function loginUser($userId) {
    startSession();
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
    $_SESSION['logged_in_at'] = time();
    
    // Clear any previous admin/delivery boy sessions
    unset($_SESSION['admin_id']);
    unset($_SESSION['delivery_boy_id']);
}

/**
 * Login admin
 */
function loginAdmin($adminId, $role = 'admin') {
    startSession();
    session_regenerate_id(true);
    $_SESSION['admin_id'] = $adminId;
    $_SESSION['admin_role'] = $role;
    $_SESSION['logged_in_at'] = time();
    
    // Clear any previous user/delivery boy sessions
    unset($_SESSION['user_id']);
    unset($_SESSION['delivery_boy_id']);
}

/**
 * Login delivery boy
 */
function loginDeliveryBoy($deliveryBoyId) {
    startSession();
    session_regenerate_id(true);
    $_SESSION['delivery_boy_id'] = $deliveryBoyId;
    $_SESSION['logged_in_at'] = time();
    
    // Clear any previous user/admin sessions
    unset($_SESSION['user_id']);
    unset($_SESSION['admin_id']);
}

/**
 * Logout user
 */
function logout() {
    startSession();
    session_destroy();
    setcookie(session_name(), '', time() - 3600);
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    startSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    startSession();
    if (empty($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

/**
 * Get CSRF token hidden input
 */
function csrfTokenInput() {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(generateCSRFToken()) . '">';
}

/**
 * Hash password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate phone
 */
function validatePhone($phone) {
    return preg_match('/^[0-9]{10}$/', preg_replace('/\D/', '', $phone));
}

/**
 * Sanitize input
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate password strength
 */
function validatePasswordStrength($password) {
    $errors = [];
    
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long';
    }
    
    return empty($errors) ? true : $errors;
}

/**
 * Translate order status slug to human-readable label
 */
function statusLabel($status) {
    $labels = [
        'pending'          => 'Order Placed',
        'confirmed'        => 'Order Confirmed',
        'preparing'        => 'Preparing',
        'ready_for_pickup' => 'Ready for Pickup',
        'picked_up'        => 'Picked Up',
        'out_for_delivery' => 'Out for Delivery',
        'delivered'        => 'Delivered',
        'cancelled'        => 'Cancelled',
    ];
    return $labels[$status] ?? ucfirst(str_replace('_', ' ', $status));
}

?>
