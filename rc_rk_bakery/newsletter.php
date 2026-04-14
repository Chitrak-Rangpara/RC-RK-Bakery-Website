<?php
// newsletter.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$database = new Database();
$db = $database->getConnection();

$email = trim($_POST['email']);

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['newsletter_error'] = 'Please enter a valid email address';
    redirect('index.php');
}

try {
    // Check if email already exists
    $check_query = "SELECT id FROM newsletter_subscribers WHERE email = ?";
    $check_stmt = $db->prepare($check_query);
    $check_stmt->execute([$email]);
    
    if ($check_stmt->fetch()) {
        $_SESSION['newsletter_error'] = 'You are already subscribed to our newsletter';
    } else {
        // Create newsletter_subscribers table if it doesn't exist
        $create_table_query = "CREATE TABLE IF NOT EXISTS newsletter_subscribers (
            id INT PRIMARY KEY AUTO_INCREMENT,
            email VARCHAR(100) UNIQUE NOT NULL,
            subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            is_active BOOLEAN DEFAULT TRUE
        )";
        $db->exec($create_table_query);
        
        // Insert new subscriber
        $insert_query = "INSERT INTO newsletter_subscribers (email) VALUES (?)";
        $insert_stmt = $db->prepare($insert_query);
        $insert_stmt->execute([$email]);
        
        $_SESSION['newsletter_success'] = 'Thank you for subscribing to our newsletter!';
    }
} catch (Exception $e) {
    $_SESSION['newsletter_error'] = 'Sorry, there was an error. Please try again.';
}

redirect('index.php');
?>
