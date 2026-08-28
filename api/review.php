<?php
require '../config/database.php';
require '../config/customer.php';
$userId = requireCustomerPage();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCSRFToken($_POST['csrf_token'] ?? '')) { http_response_code(403); exit('Invalid request.'); }
$productId = (int) ($_POST['product_id'] ?? 0); $rating = (int) ($_POST['rating'] ?? 0); $review = trim((string) ($_POST['review'] ?? ''));
if ($rating < 1 || $rating > 5 || $review === '') exit('Enter a rating and review.');
$check = $pdo->prepare("SELECT oi.order_id FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE oi.product_id=? AND o.user_id=? AND o.order_status='delivered' LIMIT 1"); $check->execute([$productId,$userId]); $orderId=$check->fetchColumn();
if (!$orderId) exit('You can review this product after a delivered purchase.');
try { $stmt=$pdo->prepare('INSERT INTO reviews(user_id,product_id,order_id,rating,review,status) VALUES(?,?,?,?,?,?)'); $stmt->execute([$userId,$productId,$orderId,$rating,$review,'pending']); header('Location: ../customer/product-details.php?id='.$productId); } catch(PDOException $e) { error_log('Review error: '.$e->getMessage()); exit('You have already reviewed this purchase.'); }
