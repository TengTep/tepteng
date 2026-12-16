<?php
/**
 * TEPTENG IT Solutions — Contact Form API Handler
 */
header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Session rate limit: max 5 submissions per 5 minutes
$rateKey = '_contact_rate';
$now = time();
$_SESSION[$rateKey] = array_values(array_filter($_SESSION[$rateKey] ?? [], fn($t) => ($now - $t) < 300));
if (count($_SESSION[$rateKey]) >= 5) {
    echo json_encode(['success' => false, 'message' => 'Too many messages sent. Please wait a few minutes before trying again.']);
    exit;
}
$_SESSION[$rateKey][] = $now;

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$type = trim($_POST['type'] ?? 'general');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validate
$errors = [];
if (empty($name)) $errors[] = 'Name is required.';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
if (empty($subject)) $errors[] = 'Subject is required.';
if (empty($message)) $errors[] = 'Message is required.';
if (!in_array($type, ['general', 'quote', 'support'])) $type = 'general';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

try {
    dbExecute(
        "INSERT INTO contact_messages (name, email, phone, subject, message, type) VALUES (?, ?, ?, ?, ?, ?)",
        [$name, $email, $phone, $subject, $message, $type]
    );
    
    echo json_encode(['success' => true, 'message' => 'Your message has been sent successfully!']);
} catch (Exception $e) {
    error_log("Contact form error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to send message. Please try again later.']);
}
