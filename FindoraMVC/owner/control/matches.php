<?php
require_once __DIR__ . '/../model/OwnerModel.php';
$root = dirname(__DIR__, 2);
require_once $root . '/common/control/auth.php';
$user = findora_require_role('owner');
require_once $root . '/common/model/WorkflowModel.php';
$wf = new WorkflowModel(findora_db());
$lostRows = $wf->getOwnerLostItems((int) $user['owner_id']);
$foundRows = $wf->getActiveFoundItems();
$matchesById = [];
foreach ($lostRows as $lost) {
    $matchesById[$lost['id']] = matchingItems($lost, $foundRows);
}
define('FINDORA_VIEW', true);
require __DIR__ . '/../view/matches.php';
