<?php
// contact_handler.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$database = new Database();
$db = $database->getConnection();

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$message = trim($_POST['message']);

$errors = [];

// Validation
if (empty($name)) {
    $errors[] = 'Name is required';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Valid email is required';
}

if (empty($message)) {
    $errors[] = 'Message is required';
}

if (empty($errors)) {
    try {
        $query = "INSERT INTO contact_messages (name, email, phone, message) VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([$name, $email, $phone, $message]);
        
        $_SESSION['contact_success'] = 'Thank you for your message! We will get back to you soon.';
    } catch (Exception $e) {
        $_SESSION['contact_error'] = 'Sorry, there was an error sending your message. Please try again.';
    }
} else {
    $_SESSION['contact_error'] = implode(', ', $errors);
}

redirect('index.php#contact');
?>
