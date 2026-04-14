<?php
// cart_handler.php
require_once 'config.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $product_id = (int)$_POST['product_id'];
        
        // Check if product exists
        $product_query = "SELECT * FROM products WHERE id = ? AND is_active = 1";
        $product_stmt = $db->prepare($product_query);
        $product_stmt->execute([$product_id]);
        
        if (!$product_stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
            exit;
        }
        
        // Check if item already in cart
        $cart_query = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
        $cart_stmt = $db->prepare($cart_query);
        $cart_stmt->execute([$user_id, $product_id]);
        $cart_item = $cart_stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($cart_item) {
            // Update quantity
            $update_query = "UPDATE cart SET quantity = quantity + 1 WHERE id = ?";
            $update_stmt = $db->prepare($update_query);
            $update_stmt->execute([$cart_item['id']]);
        } else {
            // Add new item
            $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)";
            $insert_stmt = $db->prepare($insert_query);
            $insert_stmt->execute([$user_id, $product_id]);
        }
        
        // Get updated cart count
        $count_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
        $count_stmt = $db->prepare($count_query);
        $count_stmt->execute([$user_id]);
        $count_result = $count_stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'cart_count' => $count_result['total'] ?? 0
        ]);
        
    } elseif ($action === 'remove') {
        $product_id = (int)$_POST['product_id'];
        
        $delete_query = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
        $delete_stmt = $db->prepare($delete_query);
        $delete_stmt->execute([$user_id, $product_id]);
        
        // Get updated cart count
        $count_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
        $count_stmt = $db->prepare($count_query);
        $count_stmt->execute([$user_id]);
        $count_result = $count_stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'cart_count' => $count_result['total'] ?? 0
        ]);
    }
    
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && $_GET['action'] === 'get') {
    // Get cart items
    $cart_query = "SELECT c.*, p.name, p.price, p.image 
                   FROM cart c 
                   JOIN products p ON c.product_id = p.id 
                   WHERE c.user_id = ?";
    $cart_stmt = $db->prepare($cart_query);
    $cart_stmt->execute([$user_id]);
    $cart_items = $cart_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $subtotal = 0;
    foreach ($cart_items as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    
    $delivery_fee = 50;
    $total = $subtotal + $delivery_fee;
    
    echo json_encode([
        'success' => true,
        'items' => $cart_items,
        'subtotal' => $subtotal,
        'delivery_fee' => $delivery_fee,
        'total' => $total
    ]);
}
?>
