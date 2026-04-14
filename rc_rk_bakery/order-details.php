<?php
// order-details.php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$order_id = $_GET['id'] ?? null;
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
    $_SESSION['error'] = 'Order not found';
    redirect('dashboard.php');
}

// Get order items
$items_query = "SELECT oi.*, p.name, p.image, p.description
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
    <title>Order Details - RC & RK Bakery Shop</title>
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
            <h1 class="text-2xl font-bold text-yellow-600">Order Details</h1>
            <div class="flex space-x-4">
                <a href="index.php" class="text-gray-600 hover:text-yellow-600">Home</a>
                <a href="dashboard.php" class="text-gray-600 hover:text-yellow-600">Dashboard</a>
                <a href="logout.php" class="text-gray-600 hover:text-yellow-600">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Order Header -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex flex-col md:flex-row md:justify-between md:items-center">
                    <div>
                        <h2 class="text-2xl font-bold mb-2">Order #<?php echo $order['id']; ?></h2>
                        <p class="text-gray-600">Placed on <?php echo date('M d, Y \a\t h:i A', strtotime($order['created_at'])); ?></p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <span class="inline-block px-4 py-2 rounded-full text-sm font-bold
                            <?php 
                            switch($order['status']) {
                                case 'pending': echo 'bg-yellow-100 text-yellow-800'; break;
                                case 'confirmed': echo 'bg-blue-100 text-blue-800'; break;
                                case 'preparing': echo 'bg-orange-100 text-orange-800'; break;
                                case 'ready': echo 'bg-green-100 text-green-800'; break;
                                case 'delivered': echo 'bg-gray-100 text-gray-800'; break;
                                case 'cancelled': echo 'bg-red-100 text-red-800'; break;
                            }
                            ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Order Items -->
                <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-4">Order Items</h3>
                    <div class="space-y-4">
                        <?php foreach ($order_items as $item): ?>
                            <div class="flex items-center border-b pb-4">
                                <img src="./uploads/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="w-20 h-20 object-cover rounded-lg">
                                <div class="ml-4 flex-1">
                                    <h4 class="font-bold text-lg"><?php echo htmlspecialchars($item['name']); ?></h4>
                                    <p class="text-gray-600 text-sm mb-2"><?php echo htmlspecialchars($item['description']); ?></p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-500">Quantity: <?php echo $item['quantity']; ?></span>
                                        <div class="text-right">
                                            <p class="font-bold"><?php echo formatPrice($item['price'] * $item['quantity']); ?></p>
                                            <p class="text-sm text-gray-500"><?php echo formatPrice($item['price']); ?> each</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Order Summary & Info -->
                <div class="space-y-6">
                    <!-- Order Summary -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold mb-4">Order Summary</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span>Items (<?php echo count($order_items); ?>)</span>
                                <span><?php echo formatPrice($order['total_amount']); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Delivery Fee</span>
                                <span><?php echo formatPrice($order['delivery_fee']); ?></span>
                            </div>
                            <hr>
                            <div class="flex justify-between font-bold text-lg">
                                <span>Total</span>
                                <span><?php echo formatPrice($order['total_amount'] + $order['delivery_fee']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Information -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold mb-4">Delivery Information</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="font-medium text-gray-700">Address:</span>
                                <p class="text-sm mt-1"><?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?></p>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700">Phone:</span>
                                <p class="text-sm mt-1"><?php echo htmlspecialchars($order['phone']); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Status Timeline -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold mb-4">Order Status</h3>
                        <div class="space-y-3">
                            <?php
                            $statuses = [
                                'pending' => 'Order Received',
                                'confirmed' => 'Order Confirmed',
                                'preparing' => 'Preparing Order',
                                'ready' => 'Ready for Delivery',
                                'delivered' => 'Delivered'
                            ];
                            
                            $current_status_reached = false;
                            foreach ($statuses as $status => $label):
                                $is_current = $order['status'] === $status;
                                $is_completed = !$current_status_reached && !$is_current;
                                if ($is_current) $current_status_reached = true;
                            ?>
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <?php if ($is_completed): ?>
                                            <div class="w-4 h-4 bg-green-500 rounded-full"></div>
                                        <?php elseif ($is_current): ?>
                                            <div class="w-4 h-4 bg-red-500 rounded-full animate-pulse"></div>
                                        <?php else: ?>
                                            <div class="w-4 h-4 bg-gray-300 rounded-full"></div>
                                        <?php endif; ?>
                                    </div>
                                    <span class="ml-3 text-sm <?php echo $is_current ? 'font-bold text-red-600' : ($is_completed ? 'text-green-600' : 'text-gray-400'); ?>">
                                        <?php echo $label; ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="space-y-3">
                            <?php if ($order['status'] === 'pending'): ?>
                                <button onclick="cancelOrder(<?php echo $order['id']; ?>)" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded transition">
                                    Cancel Order
                                </button>
                            <?php endif; ?>
                            <a href="index.php#menu" class="block w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded text-center transition">
                                Order Again
                            </a>
                            <button onclick="window.print()" class="w-full bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded transition">
                                Print Receipt
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function cancelOrder(orderId) {
            if (confirm('Are you sure you want to cancel this order?')) {
                fetch('cancel-order.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `order_id=${orderId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Order cancelled successfully');
                        location.reload();
                    } else {
                        alert(data.message || 'Failed to cancel order');
                    }
                })
                .catch(error => {
                    alert('Error cancelling order');
                });
            }
        }
    </script>
</body>
</html>
