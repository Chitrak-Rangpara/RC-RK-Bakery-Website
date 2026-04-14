<?php
// admin/index.php
require_once '../config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$database = new Database();
$db = $database->getConnection();

// Get dashboard statistics
$stats = [];

// Total products
$product_query = "SELECT COUNT(*) as count FROM products WHERE is_active = 1";
$product_stmt = $db->prepare($product_query);
$product_stmt->execute();
$stats['products'] = $product_stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total orders
$order_query = "SELECT COUNT(*) as count FROM orders";
$order_stmt = $db->prepare($order_query);
$order_stmt->execute();
$stats['orders'] = $order_stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total users
$user_query = "SELECT COUNT(*) as count FROM users WHERE role = 'customer'";
$user_stmt = $db->prepare($user_query);
$user_stmt->execute();
$stats['users'] = $user_stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Today's revenue
$revenue_query = "SELECT SUM(total_amount + delivery_fee) as revenue FROM orders WHERE DATE(created_at) = CURDATE()";
$revenue_stmt = $db->prepare($revenue_query);
$revenue_stmt->execute();
$stats['revenue'] = $revenue_stmt->fetch(PDO::FETCH_ASSOC)['revenue'] ?? 0;

// Recent orders
$recent_orders_query = "SELECT o.*, u.name as customer_name 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        ORDER BY o.created_at DESC 
                        LIMIT 10";
$recent_orders_stmt = $db->prepare($recent_orders_query);
$recent_orders_stmt->execute();
$recent_orders = $recent_orders_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - RC & RK Bakery</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-yellow-600">Admin Dashboard</h1>
                <div class="flex space-x-4">
                    <a href="../index.php" class="text-gray-600 hover:text-yellow-600">View Site</a>
                    <a href="../logout.php" class="text-gray-600 hover:text-yellow-600">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Total Products</h3>
                <p class="text-3xl font-bold text-blue-600"><?php echo $stats['products']; ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Total Orders</h3>
                <p class="text-3xl font-bold text-green-600"><?php echo $stats['orders']; ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Total Customers</h3>
                <p class="text-3xl font-bold text-purple-600"><?php echo $stats['users']; ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Today's Revenue</h3>
                <p class="text-3xl font-bold text-yellow-600"><?php echo formatPrice($stats['revenue']); ?></p>
            </div>
        </div>

        <!-- Navigation Menu -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <a href="products.php" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-3 rounded-full mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Manage Products</h3>
                        <p class="text-gray-600">Add, edit, and manage bakery products</p>
                    </div>
                </div>
            </a>

            <a href="orders.php" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-full mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Manage Orders</h3>
                        <p class="text-gray-600">View and update order status</p>
                    </div>
                </div>
            </a>

            <a href="customers.php" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="bg-purple-100 p-3 rounded-full mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Manage Customers</h3>
                        <p class="text-gray-600">View customer information</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Recent Orders -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4">Recent Orders</h3>
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-2 text-left">Order ID</th>
                            <th class="px-4 py-2 text-left">Customer</th>
                            <th class="px-4 py-2 text-left">Amount</th>
                            <th class="px-4 py-2 text-left">Status</th>
                            <th class="px-4 py-2 text-left">Date</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                            <tr class="border-b">
                                <td class="px-4 py-2">#<?php echo $order['id']; ?></td>
                                <td class="px-4 py-2"><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td class="px-4 py-2"><?php echo formatPrice($order['total_amount'] + $order['delivery_fee']); ?></td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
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
                                </td>
                                <td class="px-4 py-2"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                <td class="px-4 py-2">
                                    <a href="order-details.php?id=<?php echo $order['id']; ?>" class="text-blue-600 hover:text-blue-800 text-sm">View</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
