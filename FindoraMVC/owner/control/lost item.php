<?php
require_once __DIR__ . '/../model/OwnerModel.php';
$root = dirname(__DIR__, 2);
require_once $root . '/common/control/auth.php';
$user = findora_require_role('owner');
$db = findora_db();
$search = trim($_GET['search'] ?? '');
$deleteMessage = '';
$rows = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = filter_var($_POST['delete_id'], FILTER_VALIDATE_INT);
    if ($id) {
        $deleteMessage = deleteLost($db, $id, $user);
    } else {
        $deleteMessage = 'Invalid item ID.';
    }
}
$rows = listLost($db, $user, $search);
$flash = findora_take_flash();
define('FINDORA_VIEW', true);
require __DIR__ . '/../view/lost item.php';
