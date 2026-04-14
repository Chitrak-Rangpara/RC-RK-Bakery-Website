<?php
// admin/order-details.php
require_once '../config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$order_id = $_GET['id'] ?? null;
if (!$order_id) {
    redirect('orders.php');
}

$database = new Database();
$db = $database->getConnection();

// Get order details with customer info
$order_query = "SELECT o.*, u.name as customer_name, u.email as customer_email, u.mobile as customer_mobile
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE o.id = ?";
$order_stmt = $db->prepare($order_query);
$order_stmt->execute([$order_id]);
$order = $order_stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    redirect('orders.php');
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
    <title>Order #<?php echo $order['id']; ?> - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-md no-print">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-yellow-600">Order Details</h1>
                <div class="flex space-x-4">
                    <a href="orders.php" class="text-gray-600 hover:text-yellow-600">← Back to Orders</a>
                    <button onclick="window.print()" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Print</button>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Order Header -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex flex-col md:flex-row md:justify-between md:items-center">
                    <div>
                        <h2 class="text-3xl font-bold mb-2">Order #<?php echo $order['id']; ?></h2>
                        <p class="text-gray-600">Placed on <?php echo date('M d, Y \a\t h:i A', strtotime($order['created_at'])); ?></p>
                        <?php if ($order['updated_at'] !== $order['created_at']): ?>
                            <p class="text-sm text-gray-500">Last updated: <?php echo date('M d, Y \a\t h:i A', strtotime($order['updated_at'])); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <span class="inline-block px-4 py-2 rounded-full text-lg font-bold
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
                                <img src="../uploads/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="w-20 h-20 object-cover rounded-lg">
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

                <!-- Order Summary & Customer Info -->
                <div class="space-y-6">
                    <!-- Customer Information -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold mb-4">Customer Information</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="font-medium text-gray-700">Name:</span>
                                <p class="text-lg"><?php echo htmlspecialchars($order['customer_name']); ?></p>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700">Email:</span>
                                <p><?php echo htmlspecialchars($order['customer_email']); ?></p>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700">Mobile:</span>
                                <p><?php echo htmlspecialchars($order['customer_mobile']); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Information -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold mb-4">Delivery Information</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="font-medium text-gray-700">Delivery Address:</span>
                                <p class="text-sm mt-1 p-3 bg-gray-50 rounded"><?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?></p>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700">Contact Phone:</span>
                                <p class="text-lg"><?php echo htmlspecialchars($order['phone']); ?></p>
                            </div>
                        </div>
                    </div>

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
                             <div class="flex justify-between">
                                <span>GST 5%</span>
                               <?php  $gst=$order['total_amount']*5/100 ?>
                                <span><?php echo formatPrice($gst); ?></span>
                            </div>
                            <hr>
                            <div class="flex justify-between font-bold text-lg">
                                <span>Total</span>
                                <span><?php echo formatPrice($order['total_amount'] + $order['delivery_fee']+$gst); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Status Update Form -->
                    <div class="bg-white rounded-lg shadow-md p-6 no-print">
                        <h3 class="text-xl font-bold mb-4">Update Status</h3>
                        <form method="POST" action="orders.php">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-gray-700 font-bold mb-2">Order Status</label>
                                    <select name="status" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
                                        <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="confirmed" <?php echo $order['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                        <option value="preparing" <?php echo $order['status'] === 'preparing' ? 'selected' : ''; ?>>Preparing</option>
                                        <option value="ready" <?php echo $order['status'] === 'ready' ? 'selected' : ''; ?>>Ready for Delivery</option>
                                        <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                        <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                </div>
                                <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-lg">
                                    Update Status
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; }
            .no-print { display: none !important; }
            .container { max-width: none; margin: 0; padding: 20px; }
        }
    </style>
</body>
</html>
