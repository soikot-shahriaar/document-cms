<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/upload.php';

$documentId = intval($_GET['id'] ?? 0);

if (!$documentId) {
    http_response_code(404);
    die('Document not found');
}

// Get current user (if logged in)
$userId = isLoggedIn() ? getCurrentUser()['id'] : null;

// Rate limiting for downloads
if (!checkRateLimit('download', 10, 60)) {
    http_response_code(429);
    die('Too many download requests. Please try again later.');
}

// Download the document
$result = downloadDocument($documentId, $userId);

if (!$result['success']) {
    http_response_code(404);
    die($result['message']);
}

// If we reach here, the file has been sent
exit;
?>

