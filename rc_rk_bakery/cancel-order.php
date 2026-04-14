<?php
// cancel-order.php
require_once 'config.php';

if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];
$order_id = (int)$_POST['order_id'];

// Check if order belongs to user and is cancellable
$order_query = "SELECT status FROM orders WHERE id = ? AND user_id = ?";
$order_stmt = $db->prepare($order_query);
$order_stmt->execute([$order_id, $user_id]);
$order = $order_stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit;
}

if ($order['status'] !== 'pending') {
    echo json_encode(['success' => false, 'message' => 'Order cannot be cancelled']);
    exit;
}

// Cancel the order
$update_query = "UPDATE orders SET status = 'cancelled' WHERE id = ?";
$update_stmt = $db->prepare($update_query);
$success = $update_stmt->execute([$order_id]);

echo json_encode(['success' => $success]);
?>
