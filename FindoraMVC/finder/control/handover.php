<?php
require_once __DIR__ . '/../../common/control/auth.php';
$user = findora_require_role('finder');
require_once __DIR__ . '/../../common/model/WorkflowModel.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('POST required.');
}
$code = strtoupper(trim($_POST['claim_code'] ?? ''));
$location = trim($_POST['location'] ?? '');
$date = trim($_POST['date'] ?? '');
$notes = trim($_POST['notes'] ?? '');
try {
    $wf = new WorkflowModel(findora_db());
    $wf->completeHandover(
        $code,
        'finder',
        (int) $user['user_id'],
        $location,
        $date,
        $notes,
        (int) $user['finder_id']
    );
    findora_flash(
        'Handover completed. The item has been moved out of the active found-item list and into Admin history.'
    );
    header('Location: claim-requests.php');
    exit();
} catch (Throwable $e) {
    findora_flash($e->getMessage(), 'error');
    header('Location: claim-requests.php');
    exit();
}
?>
