<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security headers
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; " .
    "script-src 'self' https://unpkg.com https://cdnjs.cloudflare.com 'unsafe-inline'; " .
    "style-src 'self' https://unpkg.com https://cdnjs.cloudflare.com https://fonts.googleapis.com 'unsafe-inline'; " .
    "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com data:; " .
    "img-src 'self' data: https:; " .
    "connect-src 'self'; " .
    "frame-ancestors 'none';");

// Include database connection and functions
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/functions.php';

// Public GET pages get a 5-minute browser cache.
// Pages with CSRF forms set $no_cache = true before including this file.
if (empty($no_cache) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    setPublicCacheHeaders(300);
}

// Get current page for active state
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Office of Research, Innovation & Commercialization - University of Agriculture, Faisalabad. Promoting research excellence, fostering innovation, and facilitating commercialization.">
    <meta name="keywords" content="UAF, ORIC, Research, Innovation, Commercialization, University of Agriculture Faisalabad, HEC Grants, Patents">
    <meta name="author" content="UAF ORIC">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>UAF ORIC">
    <meta property="og:description" content="Office of Research, Innovation & Commercialization - University of Agriculture, Faisalabad">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo h('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>">
    <meta property="og:image" content="<?php echo getBaseUrl(); ?>assets/images/LOGOS/oric-logo.png">
    
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>UAF ORIC - University of Agriculture, Faisalabad</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="192x192" href="<?php echo getBaseUrl(); ?>assets/images/LOGOS/favicon.png">
    <link rel="icon" type="image/png" sizes="32x32"   href="<?php echo getBaseUrl(); ?>assets/images/LOGOS/favicon.png">
    <link rel="shortcut icon"          type="image/png" href="<?php echo getBaseUrl(); ?>assets/images/LOGOS/favicon.png">
    <link rel="apple-touch-icon"       type="image/png" href="<?php echo getBaseUrl(); ?>assets/images/LOGOS/favicon.png">
    
    <!-- Tailwind CSS (local build) -->
    <link rel="stylesheet" href="<?php echo getBaseUrl(); ?>assets/css/tailwind.min.css?v=1">

    <!-- Preconnect to external origins -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://unpkg.com" crossorigin>

    <!-- AOS CSS — async (non-render-blocking) -->
    <link rel="preload" href="https://unpkg.com/aos@2.3.1/dist/aos.css" as="style"
          onload="this.onload=null;this.rel='stylesheet'"
          integrity="sha384-/rJKQnzOkEo+daG0jMjU1IwwY9unxt1NBw3Ef2fmOJ3PW/TfAg2KXVoWwMZQZtw9"
          crossorigin="anonymous">
    <noscript><link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"></noscript>

    <!-- Font Awesome — async (non-render-blocking) -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style"
          onload="this.onload=null;this.rel='stylesheet'"
          integrity="sha384-iw3OoTErCYJJB9mCa8LNS2hbsQ7M3C0EpIsO/H5+EGAkPGc6rk+V8i04oW/K5xq0"
          crossorigin="anonymous">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>

    <!-- Google Fonts — async (non-render-blocking) -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" as="style"
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"></noscript>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo getBaseUrl(); ?>assets/css/styles.css?v=3">
    
    <?php if (!empty($extra_css)) echo $extra_css; ?>
</head>
<body class="bg-gray-50 font-inter">
    <!-- Skip to main content for accessibility -->
    <a href="#main-content" class="skip-link focus-visible">Skip to main content</a>
