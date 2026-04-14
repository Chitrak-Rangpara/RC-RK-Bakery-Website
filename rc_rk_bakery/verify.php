<xaiArtifact artifact_id="49b7bd30-eb38-4dc5-8f3b-4acc4232b245" artifact_version_id="a86d38f7-bd26-4740-a0ca-e38532729fbe" title="verify.php" contentType="text/php">


<?php
// verify.php
require_once 'config.php';

if (!isset($_SESSION['verify_user_id'])) {
    redirect('login.php');
}

$error = '';

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();
    
    $code = trim($_POST['code']);
    $user_id = $_SESSION['verify_user_id'];
    
    $query = "SELECT * FROM users WHERE id = ? AND verification_code = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$user_id, $code]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        // Update user as verified
        $update_query = "UPDATE users SET is_verified = 1, verification_code = NULL WHERE id = ?";
        $update_stmt = $db->prepare($update_query);
        $update_stmt->execute([$user_id]);
        
        // Log in user
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        
        unset($_SESSION['verify_user_id']);
        
        redirect('dashboard.php');
    } else {
        $error = 'Invalid verification code.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Code - RC & RK Bakery Shop</title>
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
        <h1 class="text-2xl font-bold mb-6 text-center">Enter Verification Code</h1>
        
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <label for="code" class="block mb-2 font-medium">Verification Code</label>
            <input
                type="text"
                id="code"
                name="code"
                placeholder="Enter 6-digit code"
                maxlength="6"
                required
                class="w-full px-4 py-2 border rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-yellow-500"
            />
            <button
                type="submit"
                class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 rounded-full transition"
            >
                Verify
            </button>
        </form>
        
        <div class="text-center mt-4">
            <a href="login.php" class="text-yellow-600 hover:text-yellow-700">← Back to Login</a>
        </div>
    </div>
</body>
</html>
