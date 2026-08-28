<?php
/**
 * Logout Handler
 * Used by all three roles
 */

require __DIR__ . '/config/auth.php';

// Determine which role was logged in and redirect appropriately
$role = getCurrentRole();
logout();

if ($role === 'admin') {
    header('Location: /admin/login.php');
} elseif ($role === 'delivery_boy') {
    header('Location: /delivery/login.php');
} else {
    header('Location: /customer/login.php');
}
exit;
?>
