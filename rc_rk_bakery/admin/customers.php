<?php
// admin/customers.php
require_once '../config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$database = new Database();
$db = $database->getConnection();

// Handle customer actions
if ($_POST && isset($_POST['action'])) {
    $user_id = (int)$_POST['user_id'];
    
    if ($_POST['action'] === 'toggle_status') {
        // Note: You might want to add an 'is_active' column to users table
        // For now, we'll just show a message
        $_SESSION['info'] = 'Customer status toggle functionality needs to be implemented.';
    }
}

// Get search and filter parameters
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'recent';

// Build query
$query = "SELECT u.*, 
                 COUNT(DISTINCT o.id) as total_orders,
                 SUM(CASE WHEN o.status = 'delivered' THEN o.total_amount + o.delivery_fee ELSE 0 END) as total_spent,
                 MAX(o.created_at) as last_order_date
          FROM users u 
          LEFT JOIN orders o ON u.id = o.user_id 
          WHERE u.role = 'customer'";

$params = [];

if (!empty($search)) {
    $query .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.mobile LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$query .= " GROUP BY u.id";

// Add sorting
switch ($sort) {
    case 'name':
        $query .= " ORDER BY u.name ASC";
        break;
    case 'orders':
        $query .= " ORDER BY total_orders DESC";
        break;
    case 'spent':
        $query .= " ORDER BY total_spent DESC";
        break;
    default:
        $query .= " ORDER BY u.created_at DESC";
}

$stmt = $db->prepare($query);
$stmt->execute($params);
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get customer statistics
$stats_query = "SELECT 
                    COUNT(*) as total_customers,
                    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as new_customers,
                    (SELECT COUNT(DISTINCT user_id) FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as active_customers
                FROM users WHERE role = 'customer'";
$stats_stmt = $db->prepare($stats_query);
$stats_stmt->execute();
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-yellow-600">Manage Customers</h1>
                <div class="flex space-x-4">
                    <a href="index.php" class="text-gray-600 hover:text-yellow-600">Dashboard</a>
                    <a href="../index.php" class="text-gray-600 hover:text-yellow-600">View Site</a>
                    <a href="../logout.php" class="text-gray-600 hover:text-yellow-600">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <!-- Info Message -->
        <?php if (isset($_SESSION['info'])): ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                <?php echo $_SESSION['info']; unset($_SESSION['info']); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Total Customers</h3>
                <p class="text-3xl font-bold text-blue-600"><?php echo $stats['total_customers']; ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">New This Month</h3>
                <p class="text-3xl font-bold text-green-600"><?php echo $stats['new_customers']; ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Active This Month</h3>
                <p class="text-3xl font-bold text-purple-600"><?php echo $stats['active_customers']; ?></p>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Search Customers</label>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Name, Email, or Mobile" 
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Sort By</label>
                    <select name="sort" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
                        <option value="recent" <?php echo $sort === 'recent' ? 'selected' : ''; ?>>Most Recent</option>
                        <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name A-Z</option>
                        <option value="orders" <?php echo $sort === 'orders' ? 'selected' : ''; ?>>Most Orders</option>
                        <option value="spent" <?php echo $sort === 'spent' ? 'selected' : ''; ?>>Highest Spent</option>
                    </select>
                </div>
                
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-lg">
                        Search & Sort
                    </button>
                </div>
            </form>
        </div>

        <!-- Customers Table -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold">Customers (<?php echo count($customers); ?>)</h2>
                <button onclick="exportCustomers()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                    Export CSV
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-2 text-left">Customer</th>
                            <th class="px-4 py-2 text-left">Contact</th>
                            <th class="px-4 py-2 text-left">Joined</th>
                            <th class="px-4 py-2 text-left">Orders</th>
                            <th class="px-4 py-2 text-left">Total Spent</th>
                            <th class="px-4 py-2 text-left">Last Order</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($customers)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-8 text-gray-500">No customers found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($customers as $customer): ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-2">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-yellow-500 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                                <?php echo strtoupper(substr($customer['name'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <p class="font-medium"><?php echo htmlspecialchars($customer['name']); ?></p>
                                                <p class="text-sm text-gray-600">ID: #<?php echo $customer['id']; ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div>
                                            <p class="text-sm"><?php echo htmlspecialchars($customer['email']); ?></p>
                                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($customer['mobile']); ?></p>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div>
                                            <p class="text-sm"><?php echo date('M d, Y', strtotime($customer['created_at'])); ?></p>
                                            <p class="text-xs text-gray-500"><?php echo date('h:i A', strtotime($customer['created_at'])); ?></p>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm font-medium">
                                            <?php echo $customer['total_orders']; ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 font-semibold">
                                        <?php echo formatPrice($customer['total_spent'] ?? 0); ?>
                                    </td>
                                    <td class="px-4 py-2">
                                        <?php if ($customer['last_order_date']): ?>
                                            <div>
                                                <p class="text-sm"><?php echo date('M d, Y', strtotime($customer['last_order_date'])); ?></p>
                                                <p class="text-xs text-gray-500"><?php echo date('h:i A', strtotime($customer['last_order_date'])); ?></p>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-gray-400">No orders</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="flex space-x-2">
                                            <button onclick="viewCustomer(<?php echo $customer['id']; ?>)" 
                                                    class="text-blue-600 hover:text-blue-800 text-sm">View</button>
                                            <button onclick="viewOrders(<?php echo $customer['id']; ?>)" 
                                                    class="text-green-600 hover:text-green-800 text-sm">Orders</button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Customer Details Modal -->
    <div id="customerModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-lg p-6 w-full max-w-2xl">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold">Customer Details</h3>
                    <button onclick="closeCustomerModal()" class="text-gray-500 hover:text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div id="customerDetails">
                    <!-- Customer details will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        function viewCustomer(customerId) {
            // Load customer details via AJAX
            fetch(`customer-details.php?id=${customerId}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('customerDetails').innerHTML = data;
                    document.getElementById('customerModal').classList.remove('hidden');
                })
                .catch(error => {
                    alert('Error loading customer details');
                });
        }

        function closeCustomerModal() {
            document.getElementById('customerModal').classList.add('hidden');
        }

        function viewOrders(customerId) {
            window.location.href = `orders.php?search=${customerId}`;
        }

        function exportCustomers() {
            const searchParams = new URLSearchParams(window.location.search);
            searchParams.set('export', 'csv');
            window.location.href = `export-customers.php?${searchParams.toString()}`;
        }
    </script>
</body>
</html>
