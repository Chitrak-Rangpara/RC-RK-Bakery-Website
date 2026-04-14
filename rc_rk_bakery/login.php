<xaiArtifact artifact_id="49b7bd30-eb38-4dc5-8f3b-4acc4232b245" artifact_version_id="a86d38f7-bd26-4740-a0ca-e38532729fbe" title="verify.php" contentType="text/php">

<?php
// login.php
require_once 'config.php';

$error = '';
$success = '';

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();
    
    $userInput = trim($_POST['userInput']);
    
    // Check if input is email or mobile
    $isEmail = filter_var($userInput, FILTER_VALIDATE_EMAIL);
    
    if ($isEmail) {
        $query = "SELECT * FROM users WHERE email = ?";
    } else {
        // Validate mobile number
        if (!preg_match('/^\d{10}$/', $userInput)) {
            $error = 'Please enter a valid 10-digit mobile number or email address.';
        } else {
            $query = "SELECT * FROM users WHERE mobile = ?";
        }
    }
    
    if (empty($error)) {
        $stmt = $db->prepare($query);
        $stmt->execute([$userInput]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // Generate verification code
            $code = generateVerificationCode();
            
            // Update verification code in database
            $update_query = "UPDATE users SET verification_code = ? WHERE id = ?";
            $update_stmt = $db->prepare($update_query);
            $update_stmt->execute([$code, $user['id']]);
            
            // Store user ID in session for verification
            $_SESSION['verify_user_id'] = $user['id'];
            
            // In a real application, send SMS/Email here
            // For demo purposes, we'll show the code
            $success = "Verification code sent! For demo: $code";
            
        } else {
            // Create new user
            $name = $isEmail ? explode('@', $userInput)[0] : 'User';
            $code = generateVerificationCode();
            
            $insert_query = "INSERT INTO users (name, " . ($isEmail ? "email" : "mobile") . ", verification_code) VALUES (?, ?, ?)";
            $insert_stmt = $db->prepare($insert_query);
            $insert_stmt->execute([$name, $userInput, $code]);
            
            $_SESSION['verify_user_id'] = $db->lastInsertId();
            $success = "Account created! Verification code sent! For demo: $code";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RC & RK Bakery Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f4f0;
            color: #2a2829;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1rem;
        }
        .container {
            background: white;
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-2xl font-bold mb-6 text-center">Admin Login</h1>
        
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo $success; ?>
            </div>
            <div class="text-center">
                <a href="verify.php" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    Enter Verification Code
                </a>
            </div>
        <?php else: ?>
            <form method="POST">
                <label for="userInput" class="block mb-2 font-medium">Mobile Number or Email Address</label>
                <input
                    type="text"
                    id="userInput"
                    name="userInput"
                    placeholder="Enter mobile number or email"
                    required
                    class="w-full px-4 py-2 border rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-yellow-500"
                />
                <button
                    type="submit"
                    class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 rounded-full transition"
                >
                    Login
                </button>
            </form>
            <p class="mt-4 text-center text-gray-600 text-sm">We'll send a verification code to your mobile or email.</p>
        <?php endif; ?>
        
        <div class="text-center mt-4">
            <a href="index.php" class="text-yellow-600 hover:text-yellow-700">← Back to Home</a>
        </div>
    </div>
</body>
</html>
