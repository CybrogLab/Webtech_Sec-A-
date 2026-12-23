<?php
require_once __DIR__ . '/../model/OwnerModel.php';
$root = dirname(__DIR__, 2);
require_once $root . '/common/control/auth.php';
$user = findora_require_role('owner');
require_once $root . '/common/model/WorkflowModel.php';
require_once __DIR__ . '/../model/upload helper.php';
$itemid = $information = '';
$lostId = (int) ($_GET['lost_item_id'] ?? 0);
$itemidErr = $lostIdErr = $proofErr = $informationErr = '';
$message = '';
$messageColor = 'red';
$db = findora_db();
$wf = new WorkflowModel($db);
$lostRows = $wf->getOwnerLostItems((int) $user['owner_id']);
$foundRows = $wf->getActiveFoundItems();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemid = strtoupper(trim($_POST['itemid'] ?? ''));
    $lostId = (int) ($_POST['lost_item_id'] ?? 0);
    $information = trim($_POST['information'] ?? '');
    if (!preg_match('/^FND-[0-9]{3,}$/', $itemid)) {
        $itemidErr = 'Select a valid found-item reference.';
    }
    if ($lostId < 1) {
        $lostIdErr = 'Select one of your lost-item reports.';
    }
    if (mb_strlen($information) < 10 || mb_strlen($information) > 2000) {
        $informationErr = 'Describe identifying details in 10-2000 characters.';
    }
    $proof = null;
    $file = $_FILES['proof'] ?? null;
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        $proofErr = 'Proof of ownership is required.';
    } else {
        $up = saveOwnerUpload($file, [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf'
        ]);
        if (!$up['success']) {
            $proofErr = $up['message'];
        } else {
            $proof = $up['filename'];
        }
    }
    if (!$itemidErr && !$lostIdErr && !$informationErr && !$proofErr) {
        try {
            $code = $wf->createClaim(
                (int) $user['owner_id'],
                (int) $user['user_id'],
                $lostId,
                $itemid,
                $proof,
                $information
            );
            findora_flash('Claim submitted. Its current status is Pending review. Reference: ' . $code);
            header('Location: owner%20dashboard.php');
            exit();
        } catch (Throwable $e) {
            if ($proof) {
                deleteOwnerUpload($proof);
            }
            $message = $e->getMessage();
        }
    } else {
        if ($proof) {
            deleteOwnerUpload($proof);
        }
        $message = 'Please correct the highlighted errors.';
    }
}

$selectedFound = $_GET['found_item'] ?? '';
define('FINDORA_VIEW', true);
require __DIR__ . '/../view/submit claim.php';
