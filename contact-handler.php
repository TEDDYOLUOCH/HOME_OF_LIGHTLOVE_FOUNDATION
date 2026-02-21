<?php
// Contact form handler - Root directory version
// This bypasses the handlers subdirectory issue

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php?error=1');
    exit;
}

// Require configuration files
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/mailer.php';

// Initialize variables
$response = ['success' => false, 'message' => ''];

try {
    // Sanitize and validate input
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    } elseif (strlen($name) < 2 || strlen($name) > 100) {
        $errors[] = 'Name must be between 2 and 100 characters';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please provide a valid email address';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    } elseif (strlen($message) < 10 || strlen($message) > 2000) {
        $errors[] = 'Message must be between 10 and 2000 characters';
    }
    
    if (!empty($subject) && strlen($subject) > 200) {
        $errors[] = 'Subject must not exceed 200 characters';
    }
    
    // If validation errors exist, redirect with error
    if (!empty($errors)) {
        error_log("Contact form validation errors: " . implode(', ', $errors));
        header('Location: contact.php?error=1');
        exit;
    }
    
    // Get client IP address
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    
    // Prepare data for database insertion
    $sql = "INSERT INTO contact_messages (name, email, subject, message, ip_address, created_at) 
            VALUES (:name, :email, :subject, :message, :ip_address, NOW())";
    
    $stmt = $pdo->prepare($sql);
    
    // Bind parameters
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':subject', $subject, PDO::PARAM_STR);
    $stmt->bindParam(':message', $message, PDO::PARAM_STR);
    $stmt->bindParam(':ip_address', $ipAddress, PDO::PARAM_STR);
    
    // Execute database insertion
    if (!$stmt->execute()) {
        $dbError = $stmt->errorInfo();
        throw new Exception('Database insertion failed: ' . $dbError[2]);
    }
    
    // Send email notification
    $destinationEmail = 'homeoflightlovefoundation@gmail.com';
    $emailSent = sendContactEmail($destinationEmail, $name, $email, $subject, $message);
    
    if (!$emailSent) {
        throw new Exception('Email sending failed - please check mailer configuration');
    }
    
    // Success - both DB and email succeeded
    header('Location: contact.php?success=1');
    exit;
    
} catch (Exception $e) {
    // Log error but don't expose sensitive information
    error_log("Contact form submission error: " . $e->getMessage());
    
    // Redirect with error parameter
    header('Location: contact.php?error=1');
    exit;
}
?>
