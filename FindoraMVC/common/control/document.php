<?php
// Look up the saved filename only after checking who may read this document.
require_once __DIR__ . '/auth.php';
$db = findora_db();
if (isset($_GET['application'])) {
    findora_require_role('moderator');
    $row = applicationFile($db, $_GET['application']);
    $directory = dirname(__DIR__, 2) . '/officer/uploads/';
} else {
    $user = findora_require_role(['moderator', 'officer', 'finder']);
    $claim = $_GET['claim'] ?? '';
    if ($user['role'] === 'finder') {
        $row = finderProof($db, $claim, $user);
    } else {
        $row = claimProof($db, $claim);
    }
    $directory = dirname(__DIR__, 2) . '/owner/uploads/';
}

$file = $directory . basename($row['filename'] ?? '');
if (!is_file($file)) {
    http_response_code(404);
    exit('Document unavailable.');
}
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
header('Content-Type: ' . mime_content_type($file));
readfile($file);
