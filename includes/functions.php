<?php
/**
 * Helper Functions for ORIC Website
 */

/**
 * Fetch a value from the site_settings table.
 * Falls back to $default if the key doesn't exist or DB is unavailable.
 */
function getSetting(string $key, string $default = ''): string
{
    static $cache = [];
    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }
    try {
        $row = fetchOne("SELECT value FROM site_settings WHERE `key` = :key", [':key' => $key]);
        $cache[$key] = ($row && $row['value'] !== null && $row['value'] !== '') ? $row['value'] : $default;
    } catch (Exception $e) {
        $cache[$key] = $default;
    }
    return $cache[$key];
}

/**
 * Emit HTTP cache headers for public, read-only pages.
 * Call near the top of pages that serve content that changes infrequently.
 *
 * @param int $maxAge Browser cache TTL in seconds (default 5 minutes)
 */
function setPublicCacheHeaders(int $maxAge = 300): void
{
    if (headers_sent()) return;
    header('Cache-Control: public, max-age=' . $maxAge . ', stale-while-revalidate=60');
    header('Vary: Accept-Encoding');
}

/**
 * Escape a value for safe HTML output
 */
function h($str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/**
 * Check if the current request is an AJAX request
 */
function isAjax(): bool {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Send a JSON response and exit
 */
function jsonResponse(bool $success, string $message): void {
    // Discard any accidental output (PHP warnings, notices) so they never corrupt the JSON body
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message]);
    exit();
}

/**
 * Get base URL for the website
 * 
 * @return string Base URL with trailing slash
 */
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $scriptName = dirname($_SERVER['SCRIPT_NAME']);
    
    // Detect if we're in a subdirectory
    $basePath = '';
    if (strpos($scriptName, '/oric-website') !== false) {
        $basePath = substr($scriptName, 0, strpos($scriptName, '/oric-website') + 14);
    }
    
    return $protocol . $host . $basePath . '/';
}

/**
 * Sanitize user input
 * 
 * @param string $input Raw input
 * @return string Sanitized input
 */
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 * 
 * @return string CSRF token
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * 
 * @param string $token Token to verify
 * @return bool True if valid
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Display flash message
 * 
 * @param string $type success, error, warning, info
 * @param string $message Message to display
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear flash message
 * 
 * @return array|null Flash message or null
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * Format date
 * 
 * @param string $date Date string
 * @param string $format Output format
 * @return string Formatted date
 */
function formatDate($date, $format = 'F j, Y') {
    return date($format, strtotime($date));
}

/**
 * Truncate text
 * 
 * @param string $text Text to truncate
 * @param int $length Maximum length
 * @param string $suffix Suffix to add
 * @return string Truncated text
 */
function truncate($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

/**
 * Get upcoming deadlines
 * 
 * @param int $limit Number of deadlines to fetch
 * @return array Array of deadline items
 */
function getUpcomingDeadlines($limit = 5) {
    try {
        $results = fetchAll(
            "SELECT title, description, DATEDIFF(deadline, CURDATE()) AS days
             FROM funding_opportunities
             WHERE deadline >= CURDATE() AND status IN ('active','upcoming')
             ORDER BY deadline ASC
             LIMIT :limit",
            [':limit' => $limit]
        );
        if (!empty($results)) {
            return $results;
        }
    } catch (Exception $e) {
        error_log("getUpcomingDeadlines failed: " . $e->getMessage());
    }

    // Fallback sample data
    return [
        ['title' => 'HEC NRPU Grants', 'description' => 'Submission closes in', 'days' => 15, 'type' => 'grant'],
        ['title' => 'PSF Research Grants', 'description' => 'Submission closes in', 'days' => 28, 'type' => 'grant'],
        ['title' => 'ORIC Workshop', 'description' => 'Registration ends in', 'days' => 7, 'type' => 'event'],
        ['title' => 'Internal Research Grants', 'description' => 'Submission closes in', 'days' => 21, 'type' => 'grant'],
    ];
}

/**
 * Get statistics for homepage
 * 
 * @return array Statistics
 */
function getStatistics() {
    try {
        $row = fetchOne("SELECT
            (SELECT COUNT(*) FROM research_projects WHERE status = 'active') AS active_projects,
            (SELECT COUNT(*) FROM research_projects WHERE LOWER(funding_source) LIKE '%industry%') AS industry_partners,
            (SELECT COUNT(*) FROM patents) AS patents_filed,
            (SELECT COUNT(*) FROM events WHERE type = 'workshop') AS workshops_conducted");
        if ($row && array_sum($row) > 0) {
            return $row;
        }
    } catch (Exception $e) {
        error_log("getStatistics failed: " . $e->getMessage());
    }

    return [
        'active_projects' => 45,
        'industry_partners' => 25,
        'patents_filed' => 10,
        'workshops_conducted' => 15,
    ];
}

/**
 * Get recent news/announcements
 * 
 * @param int $limit Number of items
 * @return array News items
 */
function getRecentNews($limit = 3) {
    try {
        $results = fetchAll(
            "SELECT title, publish_date as date, type, SUBSTRING(content, 1, 100) as excerpt
             FROM news_announcements
             WHERE status = 'published'
             ORDER BY publish_date DESC
             LIMIT :limit",
            ['limit' => $limit]
        );
        if (!empty($results)) {
            return $results;
        }
    } catch (Exception $e) {
        error_log("getRecentNews failed: " . $e->getMessage());
    }

    return [
        ['title' => 'ORIC Annual Research Forum 2025', 'date' => '2025-03-15', 'type' => 'event', 'excerpt' => 'Showcasing innovative projects from all faculties...'],
        ['title' => 'Grant Writing Masterclass', 'date' => '2025-02-28', 'type' => 'workshop', 'excerpt' => 'Learn effective strategies for writing successful research grant proposals...'],
        ['title' => 'UAF Research & Commercialization Policy 2025', 'date' => '2025-01-20', 'type' => 'announcement', 'excerpt' => 'The new draft policy is now available for feedback...'],
    ];
}

/**
 * Get upcoming events
 * 
 * @param int $limit Number of events
 * @return array Events
 */
function getUpcomingEvents($limit = 6) {
    try {
        $results = fetchAll(
            "SELECT title, event_date as date, start_time as time, venue, type, image, description
             FROM events
             WHERE event_date >= CURDATE() AND status = 'upcoming'
             ORDER BY event_date ASC
             LIMIT :limit",
            ['limit' => $limit]
        );
        if (!empty($results)) {
            return $results;
        }
    } catch (Exception $e) {
        error_log("getUpcomingEvents failed: " . $e->getMessage());
    }

    return [
        [
            'title' => 'ORIC Annual Research Forum 2025', 'date' => '2025-03-15', 'time' => '9:00 AM - 5:00 PM',
            'venue' => 'UAF Auditorium', 'type' => 'conference',
            'image' => 'assets/images/events/conference-1.jpg',
            'description' => 'Showcasing innovative projects from all faculties with industry networking opportunities.',
        ],
        [
            'title' => 'Grant Writing Masterclass', 'date' => '2025-02-28', 'time' => '10:00 AM - 2:00 PM',
            'venue' => 'ORIC Seminar Hall', 'type' => 'workshop',
            'image' => 'assets/images/events/workshop-1.jpg',
            'description' => 'Learn effective strategies for writing successful research grant proposals.',
        ],
    ];
}

/**
 * Get success stories
 * 
 * @param int $limit Number of stories
 * @return array Success stories
 */
function getSuccessStories($limit = 4) {
    try {
        $results = fetchAll(
            "SELECT title, description, researcher_name, faculty, patent_status, status, image
             FROM success_stories
             WHERE status = 'published'
             ORDER BY created_at DESC
             LIMIT :limit",
            ['limit' => $limit]
        );
        if (!empty($results)) {
            return $results;
        }
    } catch (Exception $e) {
        error_log("getSuccessStories failed: " . $e->getMessage());
    }

    return [
        [
            'title' => 'Sustainable Agriculture Solution',
            'description' => 'Dr. Ahmed\'s team developed a water-efficient irrigation system that reduces water usage by 40% while maintaining crop yield.',
            'researcher_name' => 'Dr. Ahmed Raza', 'faculty' => 'Faculty of Agriculture', 'patent_status' => 'Patent Filed',
            'image' => 'assets/images/stories/story-irrigation.jpg',
        ],
        [
            'title' => 'Medical Diagnostic App',
            'description' => 'A team of CS students created an AI-powered app that helps diagnose common diseases with 92% accuracy using symptom analysis.',
            'researcher_name' => 'Team Innovators', 'faculty' => 'Faculty of Computer Science', 'patent_status' => 'Commercialized',
            'image' => 'assets/images/stories/story-ai-app.jpg',
        ],
    ];
}

/**
 * Fetch events of a given type from the DB, normalized for the event listing pages.
 * Returns an empty array on failure so the caller can fall back to static data.
 *
 * @param string $type  DB enum value: workshop|seminar|conference|announcement
 * @param int    $limit Max rows to return
 * @return array        Normalized event rows
 */
function getEventsByType(string $type, int $limit = 20): array
{
    try {
        $rows = fetchAll(
            "SELECT title, event_date AS date, start_time AS time, venue,
                    seats, registered, status, description, image, type
             FROM events
             WHERE type = :type
             ORDER BY event_date DESC
             LIMIT :limit",
            [':type' => $type, ':limit' => $limit]
        );
        if (!empty($rows)) {
            return array_map('normalizeEventRow', $rows);
        }
    } catch (Exception $e) {
        error_log("getEventsByType({$type}) failed: " . $e->getMessage());
    }
    return [];
}

/**
 * Normalize a raw events DB row into the standard display shape used by event listing pages.
 */
function normalizeEventRow(array $r): array
{
    $seats = (int)($r['seats'] ?? 0);
    $reg   = (int)($r['registered'] ?? 0);

    if ($seats > 0 && $reg >= $seats)         $label = 'Closed';
    elseif ($seats > 0 && $reg >= $seats * 0.8) $label = 'Almost Full';
    elseif (in_array($r['status'], ['completed', 'cancelled'])) $label = 'Closed';
    elseif ($r['status'] === 'upcoming')       $label = 'Upcoming';
    else                                        $label = 'Open';

    return [
        'title'       => $r['title'],
        'date'        => $r['date'],
        'time'        => $r['time'] ?? '',
        'venue'       => $r['venue'] ?? '',
        'seats'       => $seats,
        'registered'  => $reg,
        'status'      => $label,
        'description' => $r['description'] ?? '',
        'image'       => $r['image'] ?? '',
        'speaker'     => '',
        'instructor'  => '',
        'type'        => $r['type'] ?? 'General',
    ];
}

/**
 * Fetch published announcements from news_announcements for the announcements listing page.
 * Returns an empty array on failure so the caller can fall back to static data.
 *
 * @param int $limit Max rows to return
 * @return array Normalized announcement rows
 */
function getAnnouncements(int $limit = 20): array
{
    try {
        $rows = fetchAll(
            "SELECT title, publish_date AS date, type AS category,
                    SUBSTRING(content, 1, 250) AS excerpt,
                    NULL AS deadline, image, featured
             FROM news_announcements
             WHERE status = 'published'
             ORDER BY featured DESC, publish_date DESC
             LIMIT :limit",
            [':limit' => $limit]
        );
        if (!empty($rows)) {
            return array_map(function (array $r): array {
                return [
                    'title'    => $r['title'],
                    'date'     => $r['date'],
                    'category' => ucfirst($r['category'] ?? 'General'),
                    'excerpt'  => $r['excerpt'] ?? '',
                    'deadline' => $r['deadline'] ?? null,
                    'image'    => $r['image'] ?? null,
                    'featured' => !empty($r['featured']),
                ];
            }, $rows);
        }
    } catch (Exception $e) {
        error_log("getAnnouncements failed: " . $e->getMessage());
    }
    return [];
}

/**
 * Send email
 *
 * @param string $to Recipient email
 * @param string $subject Email subject
 * @param string $body Email body
 * @param array $headers Additional headers
 * @return bool True if sent successfully
 */
function sendEmail($to, $subject, $body, $headers = []) {
    // Strip CRLF from all header fields to prevent injection
    $strip = fn($v) => str_replace(["\r", "\n"], '', $v);
    $to      = $strip($to);
    $subject = $strip($subject);

    $defaultHeaders = [
        'From'         => 'oric@uaf.edu.pk',
        'Reply-To'     => 'oric@uaf.edu.pk',
        'X-Mailer'     => 'PHP/' . phpversion(),
        'Content-Type' => 'text/html; charset=UTF-8',
    ];

    $headers = array_merge($defaultHeaders, $headers);
    $headerString = '';
    foreach ($headers as $key => $value) {
        $headerString .= $strip($key) . ': ' . $strip($value) . "\r\n";
    }

    return mail($to, $subject, $body, $headerString);
}

/**
 * Upload file
 * 
 * @param array $file $_FILES array element
 * @param string $directory Target directory
 * @param array $allowedTypes Allowed MIME types
 * @param int $maxSize Maximum file size in bytes
 * @return array Result with success status and message/path
 */
function uploadFile($file, $directory, $allowedTypes = [], $maxSize = 5242880) {
    $result = ['success' => false, 'message' => '', 'path' => ''];
    
    // Check for errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['message'] = 'File upload failed with error code: ' . $file['error'];
        return $result;
    }
    
    // Check file size
    if ($file['size'] > $maxSize) {
        $result['message'] = 'File size exceeds maximum allowed size.';
        return $result;
    }
    
    // Detect MIME server-side (never trust client-supplied MIME)
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $detectedType = $finfo->file($file['tmp_name']);

    if (!empty($allowedTypes) && !in_array($detectedType, $allowedTypes, true)) {
        $result['message'] = 'File type not allowed.';
        return $result;
    }

    // Derive extension from detected MIME — not the client-supplied filename
    $mimeExtMap = [
        'application/pdf'                                                          => 'pdf',
        'application/msword'                                                       => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'  => 'docx',
        'application/vnd.ms-excel'                                                 => 'xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'        => 'xlsx',
        'image/jpeg'                                                               => 'jpg',
        'image/png'                                                                => 'png',
        'image/gif'                                                                => 'gif',
        'image/webp'                                                               => 'webp',
        'text/plain'                                                               => 'txt',
    ];
    $extension = $mimeExtMap[$detectedType] ?? 'bin';

    // Ensure target directory exists
    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }

    // Generate unique filename using random bytes — not predictable uniqid()
    $filename = bin2hex(random_bytes(16)) . '.' . $extension;
    $targetPath = $directory . '/' . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        $result['success'] = true;
        $result['path'] = $targetPath;
        $result['filename'] = $filename;
    } else {
        $result['message'] = 'Failed to move uploaded file.';
    }
    
    return $result;
}

/**
 * Log activity
 * 
 * @param string $action Action performed
 * @param string $details Additional details
 */
function logActivity($action, $details = '') {
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    $ipAddress = $_SERVER['REMOTE_ADDR'];
    
    try {
        insert('activity_logs', [
            'user_id' => $userId,
            'action' => $action,
            'details' => $details,
            'ip_address' => $ipAddress,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    } catch (Exception $e) {
        error_log("Failed to log activity: " . $e->getMessage());
    }
}

/**
 * Check if user is logged in
 * 
 * @return bool True if logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check user role
 * 
 * @param string|array $roles Required role(s)
 * @return bool True if user has required role
 */
function hasRole($roles) {
    if (!isLoggedIn()) {
        return false;
    }
    
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    
    return in_array($_SESSION['user_role'], $roles);
}

/**
 * Redirect with message
 * 
 * @param string $url URL to redirect to
 * @param string $type Message type
 * @param string $message Message text
 */
function redirect($url, $type = null, $message = null) {
    if ($type && $message) {
        setFlashMessage($type, $message);
    }
    header("Location: " . $url);
    exit();
}

/**
 * Generate pagination
 * 
 * @param int $total Total items
 * @param int $perPage Items per page
 * @param int $currentPage Current page
 * @return array Pagination data
 */
/**
 * File-based rate limiter — survives session deletion, works across browser tabs.
 *
 * @param string $action   Logical name of the action (e.g. 'contact', 'subscribe')
 * @param string $ip       Caller IP address
 * @param int    $max      Maximum allowed attempts in the window
 * @param int    $window   Window length in seconds
 * @return bool  true = allowed, false = limit exceeded
 */
function checkRateLimit(string $action, string $ip, int $max, int $window): bool {
    $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'oric_rl';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }

    $file = $dir . DIRECTORY_SEPARATOR . md5($action . '|' . $ip) . '.json';
    $now  = time();

    $fp = @fopen($file, 'c+');
    if (!$fp) {
        return true; // fail open — never block users due to storage issues
    }

    flock($fp, LOCK_EX);

    $timestamps = json_decode(stream_get_contents($fp) ?: '[]', true) ?? [];

    // Discard timestamps outside the rolling window
    $cutoff     = $now - $window;
    $timestamps = array_values(array_filter($timestamps, fn($t) => $t > $cutoff));

    $allowed = count($timestamps) < $max;
    if ($allowed) {
        $timestamps[] = $now;
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, json_encode($timestamps));
    }

    flock($fp, LOCK_UN);
    fclose($fp);

    return $allowed;
}

function getPagination(int $total, int $perPage, int $currentPage): array
{
    $totalPages = max(1, (int) ceil($total / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;

    return [
        'total'         => $total,
        'per_page'      => $perPage,
        'current_page'  => $currentPage,
        'total_pages'   => $totalPages,
        'offset'        => $offset,
        'has_previous'  => $currentPage > 1,
        'has_next'      => $currentPage < $totalPages,
        'previous_page' => $currentPage - 1,
        'next_page'     => $currentPage + 1,
    ];
}
