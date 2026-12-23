<?php
$root = dirname(__DIR__, 2);
require_once $root . '/common/control/auth.php';
$user = findora_require_role('officer');
require_once $root . '/common/model/WorkflowModel.php';
$db = findora_db();
$wf = new WorkflowModel($db);
require_once dirname(__DIR__) . '/model/OfficerModel.php';
$model = new OfficerModel($db);
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'receive') {
            $code = strtoupper(trim($_POST['item_code'] ?? ''));
            $storage = trim($_POST['storage_location'] ?? '');
            $notes = trim($_POST['intake_notes'] ?? '');
            if (!preg_match('/^FND-[0-9]{3,}$/', $code)) {
                throw new RuntimeException('Invalid found-item reference.');
            }
            $wf->receiveItem($code, (int) $user['user_id'], $storage, $notes);
            $message = 'Item received and intake details saved.';
        } elseif ($action === 'delete') {
            $code = strtoupper(trim($_POST['item_code'] ?? ''));
            $type = $_POST['type'] ?? '';
            $model->deleteItem($type, $code);
            $message = 'Listing removed.';
        } elseif ($action === 'update') {
            $type = $_POST['type'] ?? '';
            $code = strtoupper(trim($_POST['item_code'] ?? ''));
            $status = $_POST['status'] ?? '';
            $model->updateItem($type, $code, $status);
            $message = 'Listing status updated.';
        } else {
            throw new RuntimeException('Unknown action.');
        }
    } catch (Throwable $e) {
        $message = $e->getMessage();
    }
}
$search = trim($_GET['search'] ?? '');
$rows = $model->getItems($search);
$flash = findora_take_flash();

define('FINDORA_VIEW', true);
require __DIR__ . '/../view/items.php';
