<?php
require_once __DIR__ . '/../../common/control/auth.php';
$user = findora_require_role('moderator');
require_once __DIR__ . '/../model/Dashboard.php';
header('Content-Type: application/json');
header('Cache-Control: no-store');
$action = $_GET['action'] ?? '';
if ($action === 'counts') {
    echo json_encode(dashboardCounts($user));
} elseif ($action === 'search') {
    echo json_encode(dashboardSearch(trim($_GET['q'] ?? '')));
} else {
    http_response_code(400);
    echo '[]';
}
