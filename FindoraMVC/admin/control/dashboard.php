<?php
require_once __DIR__ . '/../../common/control/auth.php';
$user = findora_require_role('moderator');
require_once __DIR__ . '/../../common/model/WorkflowModel.php';
require_once __DIR__ . '/../model/AdminModel.php';
$db = findora_db();
$stats = (new WorkflowModel($db))->getAdminStats();
$appearance = (new AdminModel($db))->getModeratorSettings((int) $user['user_id']);
$flash = findora_take_flash();

define('FINDORA_VIEW', true);
require __DIR__ . '/../view/dashboard.php';
