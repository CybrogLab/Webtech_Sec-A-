<?php
require_once __DIR__ . '/../model/OwnerModel.php';
$root = dirname(__DIR__, 2);
require_once $root . '/common/control/auth.php';
$user = findora_require_role('owner');
require_once $root . '/common/model/WorkflowModel.php';
$workflow = new WorkflowModel(findora_db());
$summary = $workflow->ownerDashboard((int) $user['owner_id'], (int) $user['user_id']);
$lostCount = $summary['lost'];
$claimCount = $summary['claims'];
$pendingCount = $summary['pending'];
$db = findora_db();
$recentItems = recentLost($db, $user);
$recentClaims = recentClaims($db, $user);
$flash = findora_take_flash();
define('FINDORA_VIEW', true);
require __DIR__ . '/../view/owner dashboard.php';
