<?php
// dashboard.php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Get user orders
$orders_query = "SELECT o.*, 
                        (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) as item_count
                 FROM orders o 
                 WHERE o.user_id = ? 
                 ORDER BY o.created_at DESC";
$orders_stmt = $db->prepare($orders_query);
$orders_stmt->execute([$user_id]);
$orders = $orders_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - RC & RK Bakery Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-md py-4">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-yellow-600">Dashboard</h1>
            <div class="flex space-x-4">
                <a href="index.php" class="text-gray-600 hover:text-yellow-600">Home</a>
                <?php if (isAdmin()): ?>
                    <a href="admin/" class="text-gray-600 hover:text-yellow-600">Admin Panel</a>
                <?php endif; ?>
                <a href="logout.php" class="text-gray-600 hover:text-yellow-600">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Profile Section -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Profile Information</h2>
                <div class="space-y-3">
                    <div>
                        <label class="font-medium text-gray-700">Name:</label>
                        <p><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">Email:</label>
                        <p><?php echo htmlspecialchars($_SESSION['user_email'] ?? 'Not provided'); ?></p>
                    </div>
                    <div>
                        <label class="font-medium text-gray-700">Role:</label>
                        <p class="capitalize"><?php echo $_SESSION['user_role']; ?></p>
                    </div>
                </div>
                <button class="mt-4 bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                    Edit Profile
                </button>
            </div>

            <!-- Orders Section -->
            <div class="md:col-span-2 bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Your Orders</h2>
                
                <?php if (empty($orders)): ?>
                    <p class="text-gray-600">No orders found. <a href="index.php#menu" class="text-yellow-600 hover:underline">Start shopping!</a></p>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($orders as $order): ?>
                            <div class="border rounded-lg p-4">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-bold text-lg">Order #<?php echo $order['id']; ?></h3>
                                        <p class="text-gray-600"><?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></p>
                                        <p class="text-sm text-gray-500"><?php echo $order['item_count']; ?> items</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-lg"><?php echo formatPrice($order['total_amount'] + $order['delivery_fee']); ?></p>
                                        <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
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
                                <div class="mt-3">
                                    <button class="text-yellow-600 hover:text-yellow-700 text-sm" onclick="viewOrder(<?php echo $order['id']; ?>)">
                                        View Details
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function viewOrder(orderId) {
            window.location.href = `order-details.php?id=${orderId}`;
        }
    </script>
</body>
</html>
