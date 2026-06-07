<?php
/**
 * Newsletter Subscription Handler
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (isAjax()) {
        jsonResponse(false, 'Invalid request method.');
    }
    redirect('index.php', 'error', 'Invalid request.');
}

// Rate limit: max 3 subscribe attempts per IP per hour (file-backed, not bypassable via cookie)
$ip = filter_var($_SERVER['REMOTE_ADDR'] ?? '', FILTER_VALIDATE_IP) ?: 'unknown';
if (!checkRateLimit('subscribe', $ip, 3, 3600)) {
    $msg = 'Too many requests. Please try again in an hour.';
    if (isAjax()) {
        http_response_code(429);
        jsonResponse(false, $msg);
    }
    redirect('index.php', 'error', $msg);
}

// Verify CSRF
$csrfToken = $_POST['csrf_token'] ?? '';
if (!verifyCSRFToken($csrfToken)) {
    if (isAjax()) {
        jsonResponse(false, 'Security token expired. Please refresh the page.');
    }
    redirect('index.php', 'error', 'Security token expired.');
}

// Validate email
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    if (isAjax()) {
        http_response_code(400);
        jsonResponse(false, 'Please enter a valid email address.');
    }
    redirect('index.php', 'error', 'Please enter a valid email address.');
}

// Token is set only for brand-new subscriptions; used later for the confirmation email
$token = '';

// Try to store in database
try {
    // Check if already subscribed
    $existing = fetchOne("SELECT id, status, unsubscribe_token FROM newsletter_subscribers WHERE email = :email", ['email' => $email]);

    if ($existing) {
        if ($existing['status'] === 'active') {
            $msg = 'You are already subscribed to our newsletter!';
        } else {
            // Re-activate unsubscribed email; ensure a fresh token exists
            $reactivateData = ['status' => 'active'];
            if (empty($existing['unsubscribe_token'])) {
                $reactivateData['unsubscribe_token'] = bin2hex(random_bytes(32));
            }
            update('newsletter_subscribers', $reactivateData, 'id = :id', ['id' => $existing['id']]);
            $msg = 'Welcome back! Your subscription has been reactivated.';
        }
        unset($_SESSION['csrf_token']);
        if (isAjax()) {
            jsonResponse(true, $msg);
        }
        redirect('index.php', 'info', $msg);
    }

    $token = bin2hex(random_bytes(32));
    insert('newsletter_subscribers', [
        'email'             => $email,
        'status'            => 'active',
        'unsubscribe_token' => $token,
        'created_at'        => date('Y-m-d H:i:s'),
    ]);
} catch (Exception $e) {
    error_log("Newsletter subscription failed: " . $e->getMessage());
}

// Send confirmation email if a fresh subscription was created
if (!empty($token)) {
    $scheme      = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host        = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir   = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $baseUrl     = $scheme . '://' . $host . $scriptDir;
    $unsubLink   = $baseUrl . '/unsubscribe.php?token=' . urlencode($token);

    $emailBody = '<!DOCTYPE html><html><body style="font-family:Arial,sans-serif;color:#333;max-width:600px;margin:0 auto;padding:20px">
<h2 style="color:#15803d">Thank You for Subscribing!</h2>
<p>You are now subscribed to the ORIC UAF newsletter. You will receive updates on research opportunities, events, and announcements.</p>
<p style="margin-top:32px;font-size:12px;color:#777">
  If you did not request this subscription, or wish to unsubscribe at any time, please
  <a href="' . $unsubLink . '" style="color:#15803d">click here to unsubscribe</a>.
</p>
</body></html>';

    sendEmail($email, 'Subscription Confirmed – ORIC UAF Newsletter', $emailBody);
}

// Regenerate CSRF token
unset($_SESSION['csrf_token']);

$successMsg = 'Thank you for subscribing! You will receive updates about research opportunities and events.';

if (isAjax()) {
    jsonResponse(true, $successMsg);
}

redirect('index.php', 'success', $successMsg);
