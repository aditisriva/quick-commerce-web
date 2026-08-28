<?php
/**
 * Delivery Boy Logout Handler
 */
require_once __DIR__ . '/../config/auth.php';

startSession();
unset($_SESSION['delivery_boy_id']);
unset($_SESSION['logged_in_at']);

header('Location: login.php');
exit;
?>
