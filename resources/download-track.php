<?php
/**
 * Download tracking endpoint.
 * Usage: download-track.php?id=<download_id>
 * Increments download_count then redirects to the file.
 */
require_once '../includes/db_connect.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    exit('Invalid download ID.');
}

try {
    $row = fetchOne(
        "SELECT file_path, external_link, title FROM downloads WHERE id = :id AND status = 'published'",
        [':id' => $id]
    );

    if (!$row) {
        http_response_code(404);
        exit('Download not found.');
    }

    // Increment counter (best-effort; don't fail if it errors)
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("UPDATE downloads SET download_count = download_count + 1 WHERE id = :id");
        $stmt->execute([':id' => $id]);
    } catch (Exception $e) { /* non-fatal */ }

    // Determine target URL
    if (!empty($row['file_path'])) {
        // Serve via PHP to keep file inside storage/ unexposed to direct URL guessing
        $filePath = __DIR__ . '/../admin/storage/app/public/' . $row['file_path'];
        if (file_exists($filePath)) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($filePath) ?: 'application/octet-stream';
            $filename = basename($filePath);
            $encodedName = rawurlencode($filename);
            header('Content-Type: ' . $mime);
            header('Content-Disposition: attachment; filename="' . str_replace(['"', "\r", "\n"], '', $filename) . '"; filename*=UTF-8\'\'' . $encodedName);
            header('Content-Length: ' . filesize($filePath));
            header('Cache-Control: no-cache');
            readfile($filePath);
            exit;
        }
        // Fallback: redirect to public storage URL
        $publicHref = '../admin/public/storage/' . $row['file_path'];
        header('Location: ' . $publicHref);
        exit;
    } elseif (!empty($row['external_link'])) {
        $parsedUrl = parse_url($row['external_link']);
        $allowedSchemes = ['http', 'https'];
        if (!$parsedUrl || !isset($parsedUrl['scheme']) || !in_array(strtolower($parsedUrl['scheme']), $allowedSchemes, true)) {
            http_response_code(400);
            exit('Invalid download URL.');
        }
        header('Location: ' . $row['external_link']);
        exit;
    } else {
        http_response_code(404);
        exit('File not available.');
    }
} catch (Exception $e) {
    http_response_code(500);
    exit('Server error. Please try again.');
}