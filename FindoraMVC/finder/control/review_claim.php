<?php
require_once __DIR__ . '/../../common/control/auth.php';
$user = findora_require_role('finder');
require_once __DIR__ . '/../../common/model/WorkflowModel.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('POST required.');
}
$code = strtoupper(trim($_POST['claim_code'] ?? ''));
$decision = $_POST['decision'] ?? '';
$notes = trim($_POST['notes'] ?? '');
try {
    if (!preg_match('/^CLM-[0-9]{3,}$/', $code)) {
        throw new RuntimeException('Invalid claim reference.');
    }
    $wf = new WorkflowModel(findora_db());
    $wf->reviewClaim($code, 'finder', (int) $user['user_id'], $decision, $notes, (int) $user['finder_id']);
    findora_flash('Claim review saved. Current status: ' . $decision);
    header('Location: claim-requests.php');
    exit();
} catch (Throwable $e) {
    findora_flash($e->getMessage(), 'error');
    header('Location: claim-requests.php');
    exit();
}
?>
