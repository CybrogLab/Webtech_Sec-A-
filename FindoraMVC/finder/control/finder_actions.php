<?php
require_once __DIR__ . '/../../common/control/auth.php';
$user = findora_require_role('finder');
require_once __DIR__ . '/../model/FinderModel.php';
$model = new FinderModel(findora_db());
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('POST required.');
}
$code = strtoupper(trim($_POST['item_code'] ?? ''));
$action = $_POST['action'] ?? '';
if (!preg_match('/^FND-[0-9]{3,}$/', $code)) {
    findora_flash('Invalid found-item reference.', 'error');
    header('Location: my-found-items.php');
    exit();
}
try {
    if ($action === 'delete') {
        $deleted = $model->deleteFoundItem($code, (int) $user['finder_id']);
        findora_flash($deleted ? 'Found item deleted.' : 'Item not found.', $deleted ? 'success' : 'error');
    } elseif ($action === 'update') {
        $status = $_POST['status'] ?? '';
        $model->updateFoundItem($code, (int) $user['finder_id'], $status);
        findora_flash('Found-item status updated.');
    } else {
        throw new RuntimeException('Invalid Finder action.');
    }
} catch (Throwable $e) {
    findora_flash($e->getMessage(), 'error');
}
header('Location: my-found-items.php');
exit();
?>
