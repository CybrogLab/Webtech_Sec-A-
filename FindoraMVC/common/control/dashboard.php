<?php
if (!defined('FINDORA_VIEW')) {
    exit();
}
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../model/Reports.php';
$user = findora_require_role(['owner', 'finder', 'officer', 'moderator']);
$role = $user['role'];
$folder = $role === 'moderator' ? 'admin' : $role;
require_once dirname(__DIR__, 2) . "/$folder/model/Dashboard.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['layout'])) {
        $layout = $_POST['layout'] === 'compact' ? 'compact' : 'normal';
        preference('findora_layout_' . $role, $layout);
    } elseif ($role !== 'moderator') {
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $reason = trim($_POST['reason'] ?? '');
        if (mb_strlen($reason) >= 10 && mb_strlen($reason) <= 500 && reportListing($user, $code, $reason)) {
            findora_flash('Your concern was sent to the moderator.');
        } else {
            findora_flash('Use an available listing code and 10 to 500 characters.', 'error');
        }
    }
    header('Location: ' . findora_base_url() . '/dashboard.php');
    exit();
}
$links = [
    'owner' => [
        'My reports and claims' => 'owner/control/owner%20dashboard.php',
        'Report a loss' => 'owner/control/report%20lost.php',
        'Submit claim' => 'owner/control/submit%20claim.php'
    ],
    'finder' => [
        'Finder dashboard' => 'finder/control/dashboard.php',
        'Report a find' => 'finder/control/report-found.php',
        'Review claims' => 'finder/control/claim-requests.php'
    ],
    'officer' => [
        'Item intake' => 'officer/control/items.php',
        'Review claims' => 'officer/control/claims.php'
    ],
    'moderator' => [
        'Moderator dashboard' => 'admin/control/dashboard.php',
        'Applications' => 'admin/control/database.php#applications',
        'User reports' => 'admin/control/database.php#reports',
        'Manage users' => 'admin/control/database.php#users'
    ]
];
$labels = [
    'owner' => 'Found items',
    'finder' => 'Lost items',
    'officer' => 'Found items and custody',
    'moderator' => 'Registered users'
];
$counts = dashboardCounts($user);
$compact = ($_COOKIE['findora_layout_' . $role] ?? '') === 'compact';
$flash = findora_take_flash();
require __DIR__ . '/../view/dashboard.php';
