<?php
/**
 * Contact Form Submission Handler
 * 
 * Handles form submissions from index.php and contact.php.
 * Validates CSRF, sanitizes input, stores in DB, sends email notification.
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (isAjax()) {
        jsonResponse(false, 'Invalid request method.');
    }
    redirect('contact.php', 'error', 'Invalid request method.');
}

// Rate limit: max 5 contact form submissions per IP per hour (file-backed, not bypassable via cookie)
$ip = filter_var($_SERVER['REMOTE_ADDR'] ?? '', FILTER_VALIDATE_IP) ?: 'unknown';
if (!checkRateLimit('contact', $ip, 5, 3600)) {
    $msg = 'Too many submissions. Please try again later.';
    if (isAjax()) {
        http_response_code(429);
        jsonResponse(false, $msg);
    }
    redirect('contact.php', 'error', $msg);
}

// Verify CSRF token
$csrfToken = $_POST['csrf_token'] ?? '';
if (!verifyCSRFToken($csrfToken)) {
    if (isAjax()) {
        jsonResponse(false, 'Security token expired. Please refresh the page and try again.');
    }
    redirect('contact.php', 'error', 'Security token expired. Please refresh the page.');
}

// Honeypot check — bots fill hidden fields, real users leave them blank
if (!empty($_POST['website'])) {
    if (isAjax()) jsonResponse(true, 'Thank you for your message! We will get back to you soon.');
    redirect('contact.php', 'success', 'Thank you for your message! We will get back to you soon.');
}

// Collect and sanitize input
$name = sanitize($_POST['name'] ?? ($_POST['first_name'] ?? '') . ' ' . ($_POST['last_name'] ?? ''));
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$phone = sanitize($_POST['phone'] ?? '');
$subject = sanitize($_POST['subject'] ?? 'General Inquiry');
$message = sanitize($_POST['message'] ?? '');

// Validate required fields
$errors = [];
if (empty(trim($name))) {
    $errors[] = 'Name is required.';
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}
if (empty(trim($message))) {
    $errors[] = 'Message is required.';
}

if (!empty($errors)) {
    $errorMsg = implode(' ', $errors);
    if (isAjax()) {
        http_response_code(400);
        jsonResponse(false, $errorMsg);
    }
    redirect('contact.php', 'error', $errorMsg);
}

// Try to store in database
$stored = false;
try {
    insert('contact_submissions', [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'subject' => $subject,
        'message' => $message,
        'ip_address' => filter_var($_SERVER['REMOTE_ADDR'] ?? '', FILTER_VALIDATE_IP) ?: null,
        'created_at' => date('Y-m-d H:i:s'),
    ]);
    $stored = true;
} catch (Exception $e) {
    error_log("Failed to store contact submission: " . $e->getMessage());
}

// Send email notification
$safeIp = filter_var($_SERVER['REMOTE_ADDR'], FILTER_VALIDATE_IP) ?: 'unknown';
$safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$emailBody = "
<html>
<body style='font-family: Arial, sans-serif;'>
    <h2>New Contact Form Submission</h2>
    <p><strong>Name:</strong> {$name}</p>
    <p><strong>Email:</strong> {$safeEmail}</p>
    <p><strong>Phone:</strong> {$phone}</p>
    <p><strong>Subject:</strong> {$subject}</p>
    <p><strong>Message:</strong></p>
    <p>{$message}</p>
    <hr>
    <p style='color: #666; font-size: 12px;'>
        Submitted on " . date('F j, Y \a\t g:i A') . " from IP: {$safeIp}
    </p>
</body>
</html>";

$emailSent = sendEmail('oric@uaf.edu.pk', "Contact Form: {$subject}", $emailBody);

// Log the activity
try {
    logActivity('contact_form_submitted', "From: {$name} ({$email}) - Subject: {$subject}");
} catch (Exception $e) {
    // Silently fail — logging shouldn't break the user experience
}

// Regenerate CSRF token after successful submission
unset($_SESSION['csrf_token']);

// Respond
$successMsg = 'Thank you for your message! We will get back to you soon.';

if (isAjax()) {
    jsonResponse(true, $successMsg);
}

redirect('contact.php', 'success', $successMsg);
