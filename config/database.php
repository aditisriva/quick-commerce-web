<?php
/**
 * Central Database Configuration
 * Using PDO with prepared statements
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Change if you have a password
define('DB_NAME', 'quick_commerce');

try {
    // Create PDO connection
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME,
        DB_USER,
        DB_PASS,
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_CHARSET => 'utf8mb4'
        )
    );
} catch (PDOException $e) {
    // Log the error but don't expose database details to users
    error_log('Database connection failed: ' . $e->getMessage());
    die('Database connection error. Please try again later.');
}

/**
 * Helper function to get database instance
 */
function getDB() {
    global $pdo;
    return $pdo;
}

/**
 * Helper function to generate unique order number
 */
function generateOrderNumber() {
    return 'QK' . date('YmdHis') . rand(1000, 9999);
}

/**
 * Helper function to get setting value
 */
function getSetting($key, $default = null) {
    try {
        $stmt = getDB()->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['setting_value'] : $default;
    } catch (Exception $e) {
        error_log('Setting retrieval error: ' . $e->getMessage());
        return $default;
    }
}

?>
