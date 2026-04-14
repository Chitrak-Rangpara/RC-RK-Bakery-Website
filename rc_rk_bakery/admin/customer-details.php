<?php
// admin/customer-details.php
require_once '../config.php';

if (!isLoggedIn() || !isAdmin()) {
    exit;
}

$customer_id = $_GET['id'] ?? null;
if (!$customer_id) {
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Get customer details
$customer_query = "SELECT u.*, 
                          COUNT(DISTINCT o.id) as total_orders,
                          SUM(CASE WHEN o.status = 'delivered' THEN o.total_amount + o.delivery_fee ELSE 0 END) as total_spent,
                          MAX(o.created_at) as last_order_date,
                          MIN(o.created_at) as first_order_date
                   FROM users u 
                   LEFT JOIN orders o ON u.id = o.user_id 
                   WHERE u.id = ? AND u.role = 'customer'
                   GROUP BY u.id";
$customer_stmt = $db->prepare($customer_query);
$customer_stmt->execute([$customer_id]);
$customer = $customer_stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    echo '<p class="text-red-500">Customer not found</p>';
    exit;
}

// Get recent orders
$orders_query = "SELECT o.*, 
                        (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) as item_count
                 FROM orders o 
                 WHERE o.user_id = ? 
                 ORDER BY o.created_at DESC 
                 LIMIT 5";
$orders_stmt = $db->prepare($orders_query);
$orders_stmt->execute([$customer_id]);
$recent_orders = $orders_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="space-y-6">
    <!-- Customer Info -->
    <div class="grid grid-cols-2 gap-4">
        <div>
            <h4 class="font-bold text-gray-700 mb-2">Personal Information</h4>
            <div class="space-y-2">
                <p><span class="font-medium">Name:</span> <?php echo htmlspecialchars($customer['name']); ?></p>
                <p><span class="font-medium">Email:</span> <?php echo htmlspecialchars($customer['email']); ?></p>
                <p><span class="font-medium">Mobile:</span> <?php echo htmlspecialchars($customer['mobile']); ?></p>
                <p><span class="font-medium">Joined:</span> <?php echo date('M d, Y', strtotime($customer['created_at'])); ?></p>
                <p><span class="font-medium">Verified:</span> 
                    <span class="<?php echo $customer['is_verified'] ? 'text-green-600' : 'text-red-600'; ?>">
                        <?php echo $customer['is_verified'] ? 'Yes' : 'No'; ?>
                    </span>
                </p>
            </div>
        </div>
        
        <div>
            <h4 class="font-bold text-gray-700 mb-2">Order Statistics</h4>
            <div class="space-y-2">
                <p><span class="font-medium">Total Orders:</span> <?php echo $customer['total_orders']; ?></p>
                <p><span class="font-medium">Total Spent:</span> <?php echo formatPrice($customer['total_spent'] ?? 0); ?></p>
                <p><span class="font-medium">First Order:</span> 
                    <?php echo $customer['first_order_date'] ? date('M d, Y', strtotime($customer['first_order_date'])) : 'Never'; ?>
                </p>
                <p><span class="font-medium">Last Order:</span> 
                    <?php echo $customer['last_order_date'] ? date('M d, Y', strtotime($customer['last_order_date'])) : 'Never'; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <?php if (!empty($recent_orders)): ?>
        <div>
            <h4 class="font-bold text-gray-700 mb-3">Recent Orders</h4>
            <div class="space-y-2">
                <?php foreach ($recent_orders as $order): ?>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                        <div>
                            <span class="font-medium">#<?php echo $order['id']; ?></span>
                            <span class="text-sm text-gray-600 ml-2"><?php echo $order['item_count']; ?> items</span>
                        </div>
                        <div class="text-right">
                            <p class="font-medium"><?php echo formatPrice($order['total_amount'] + $order['delivery_fee']); ?></p>
                            <p class="text-xs text-gray-500"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

## Export Customers CSV

<?php // admin/export-customers.php require_once '../config.php'; if (!isLoggedIn() || !isAdmin()) { redirect('../login.php'); } $database = new Database(); $db = $database->getConnection(); // Get search parameter $search = $_GET['search'] ?? ''; $sort = $_GET['sort'] ?? 'recent'; // Build query (same as customers.php) $query = "SELECT u.*, COUNT(DISTINCT o.id) as total_orders, SUM(CASE WHEN o.status = 'delivered' THEN o.total_amount + o.delivery_fee ELSE 0 END) as total_spent, MAX(o.created_at) as last_order_date FROM users u LEFT JOIN orders o ON u.id = o.user_id WHERE u.role = 'customer'"; $params = []; if (!empty($search)) { $query .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.mobile LIKE ?)"; $search_param = "%$search%"; $params[] = $search_param; $params[] = $search_param; $params[] = $search_param; } $query .= " GROUP BY u.id"; // Add sorting switch ($sort) { case 'name': $query .= " ORDER BY u.name ASC"; break; case 'orders': $query .= " ORDER BY total_orders DESC"; break; case 'spent': $query .= " ORDER BY total_spent DESC"; break; default: $query .= " ORDER BY u.created_at DESC"; } $stmt = $db->prepare($query); $stmt->execute($params); $customers = $stmt->fetchAll(PDO::FETCH_ASSOC); // Set headers for CSV download header('Content-Type: text/csv'); header('Content-Disposition: attachment; filename="customers_' . date('Y-m-d') . '.csv"'); // Create output stream $output = fopen('php://output', 'w'); // Write CSV headers fputcsv($output, [ 'ID', 'Name', 'Email', 'Mobile', 'Joined Date', 'Verified', 'Total Orders', 'Total Spent', 'Last Order Date' ]); // Write customer data foreach ($customers as $customer) { fputcsv($output, [ $customer['id'], $customer['name'], $customer['email'], $customer['mobile'], date('Y-m-d H:i:s', strtotime($customer['created_at'])), $customer['is_verified'] ? 'Yes' : 'No', $customer['total_orders'], $customer['total_spent'] ?? 0, $customer['last_order_date'] ? date('Y-m-d H:i:s', strtotime($customer['last_order_date'])) : 'Never' ]); } fclose($output); exit; ?>