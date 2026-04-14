<?php
// order-success.php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$order_id = $_GET['order_id'] ?? null;
if (!$order_id) {
    redirect('dashboard.php');
}

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Get order details
$order_query = "SELECT o.*, 
                       (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) as item_count
                FROM orders o 
                WHERE o.id = ? AND o.user_id = ?";
$order_stmt = $db->prepare($order_query);
$order_stmt->execute([$order_id, $user_id]);
$order = $order_stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    redirect('dashboard.php');
}

// Get order items
$items_query = "SELECT oi.*, p.name, p.image
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = ?";
$items_stmt = $db->prepare($items_query);
$items_stmt->execute([$order_id]);
$order_items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - RC & RK Bakery Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap');
        body { font-family: 'Poppins', sans-serif; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-md py-4">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <h1 class="text-2xl font-bold text-yellow-600">RC & RK Bakery</h1>
            </div>
            <div class="flex space-x-4">
                <a href="index.php" class="text-gray-600 hover:text-yellow-600">Home</a>
                <a href="dashboard.php" class="text-gray-600 hover:text-yellow-600">Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Success Header -->
            <div class="bg-green-500 text-white p-6 text-center">
                <div class="mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold mb-2">Order Placed Successfully!</h1>
                <p class="text-green-100">Thank you for your order. We'll start preparing it right away.</p>
            </div>

            <!-- Order Details -->
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <h3 class="font-bold text-gray-700 mb-1">Order Number</h3>
                        <p class="text-lg font-semibold text-yellow-600">#<?php echo $order['id']; ?></p>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-700 mb-1">Order Date</h3>
                        <p><?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></p>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-700 mb-1">Status</h3>
                        <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-700 mb-1">Total Amount</h3>
                        <p class="text-lg font-semibold"><?php echo formatPrice($order['total_amount'] + $order['delivery_fee']); ?></p>
                    </div>
                </div>

                <!-- Delivery Information -->
                <div class="mb-6">
                    <h3 class="font-bold text-gray-700 mb-3">Delivery Information</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="mb-2">
                            <span class="font-medium text-gray-600">Address:</span>
                            <p><?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?></p>
                        </div>
                        <div>
                            <span class="font-medium text-gray-600">Phone:</span>
                            <span><?php echo htmlspecialchars($order['phone']); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="mb-6">
                    <h3 class="font-bold text-gray-700 mb-3">Order Items</h3>
                    <div class="space-y-3">
                        <?php foreach ($order_items as $item): ?>
                            <div class="flex justify-between items-center border-b pb-2">
                                <div class="flex items-center">
                                    <img src="./uploads/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="w-12 h-12 object-cover rounded">
                                    <div class="ml-3">
                                        <h4 class="font-medium"><?php echo htmlspecialchars($item['name']); ?></h4>
                                        <p class="text-sm text-gray-600">Qty: <?php echo $item['quantity']; ?> × <?php echo formatPrice($item['price']); ?></p>
                                    </div>
                                </div>
                                <span class="font-bold"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Order Total -->
                <div class="border-t pt-4 space-y-2">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span><?php echo formatPrice($order['total_amount']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Delivery Fee:</span>
                        <span><?php echo formatPrice($order['delivery_fee']); ?></span>
                    </div>
                    <div class="flex justify-between font-bold text-lg border-t pt-2">
                        <span>Total:</span>
                        <span><?php echo formatPrice($order['total_amount'] + $order['delivery_fee']); ?></span>
                    </div>
                </div>

                <!-- Expected Delivery -->
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <h4 class="font-bold text-blue-800 mb-2">What's Next?</h4>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>• We'll confirm your order within 15 minutes</li>
                        <li>• Your order will be prepared fresh</li>
                        <li>• Expected delivery: 45-60 minutes</li>
                        <li>• You can track your order status in your dashboard</li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 flex flex-col sm:flex-row gap-4">
                    <a href="dashboard.php" class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-4 rounded-lg text-center transition">
                        View All Orders
                    </a>
                    <a href="index.php#menu" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-4 rounded-lg text-center transition">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2025 RC & RK Bakery Shop. All rights reserved.</p>
            <p class="text-gray-400 mt-2">Need help? Call us at +91 8866013076</p>
        </div>
    </footer>
</body>
</html>
