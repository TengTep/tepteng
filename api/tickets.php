<?php
/**
 * TEPTENG IT Solutions — Ticket Submission API
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']); exit;
}

// Session rate limit: max 5 submissions per 5 minutes
$rateKey = '_ticket_rate';
$now = time();
$_SESSION[$rateKey] = array_values(array_filter($_SESSION[$rateKey] ?? [], fn($t) => ($now - $t) < 300));
if (count($_SESSION[$rateKey]) >= 5) {
    echo json_encode(['success' => false, 'message' => 'Too many requests submitted. Please wait a few minutes before trying again.']);
    exit;
}
$_SESSION[$rateKey][] = $now;

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$serviceId = (int)($_POST['service_id'] ?? 0) ?: null;
$subject = trim($_POST['subject'] ?? '');
$description = trim($_POST['description'] ?? '');
$priority = in_array($_POST['priority'] ?? '', ['low','medium','high','urgent']) ? $_POST['priority'] : 'medium';

$errors = [];
if (empty($name)) $errors[] = 'Name is required.';
if (empty($subject)) $errors[] = 'Subject is required.';
if (empty($description)) $errors[] = 'Description is required.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]); exit;
}

try {
    $ticketNumber = generateTicketNumber();
    dbExecute(
        "INSERT INTO service_requests (ticket_number, customer_name, customer_email, customer_phone, service_id, subject, description, priority) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
        [$ticketNumber, $name, $email, $phone, $serviceId, $subject, $description, $priority]
    );
    echo json_encode(['success' => true, 'message' => 'Ticket submitted! Your ticket number is: ' . $ticketNumber, 'ticket_number' => $ticketNumber]);
} catch (Exception $e) {
    error_log("Ticket submission error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to submit ticket.']);
}
