<?php
$root = dirname(__DIR__, 2);
require_once $root . '/common/control/auth.php';
$user = findora_require_role('officer');
require_once $root . '/common/model/WorkflowModel.php';
$wf = new WorkflowModel(findora_db());
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'review') {
            $code = strtoupper(trim($_POST['claim_code'] ?? ''));
            $decision = $_POST['decision'] ?? '';
            $notes = trim($_POST['notes'] ?? '');
            $wf->reviewClaim($code, 'officer', (int) $user['user_id'], $decision, $notes);
            $message = 'Claim review saved. Status: ' . $decision;
        } elseif ($action === 'handover') {
            $wf->completeHandover(
                strtoupper(trim($_POST['claim_code'] ?? '')),
                'officer',
                (int) $user['user_id'],
                trim($_POST['location'] ?? ''),
                trim($_POST['handover_date'] ?? ''),
                trim($_POST['notes'] ?? '')
            );
            $message = 'Handover completed. The current item was archived for Moderator history.';
        } else {
            throw new RuntimeException('Unknown action.');
        }
    } catch (Throwable $e) {
        $message = $e->getMessage();
    }
}
$claims = $wf->getClaimsForReviewer('officer', (int) $user['user_id']);

define('FINDORA_VIEW', true);
require __DIR__ . '/../view/claims.php';
