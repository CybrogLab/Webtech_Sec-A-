<?php
require_once __DIR__ . '/../../common/control/auth.php';
$user = findora_require_role('finder');
require_once __DIR__ . '/../../common/model/WorkflowModel.php';
$wf = new WorkflowModel(findora_db());
$rows = $wf->getFinderItems((int) $user['finder_id']);
$flash = findora_take_flash();

define('FINDORA_VIEW', true);
require __DIR__ . '/../view/my-found-items.php';
