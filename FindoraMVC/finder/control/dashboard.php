<?php
require_once __DIR__ . '/../../common/control/auth.php';
$user = findora_require_role('finder');
require_once __DIR__ . '/../model/FinderModel.php';
$model = new FinderModel(findora_db());
$summary = $model->dashboardSummary((int) $user['finder_id']);
$total = $summary['total'];
$active = $summary['active'];
$pending = $summary['pending'];
$items = $model->recentItems((int) $user['finder_id'], 6);
$flash = findora_take_flash();

define('FINDORA_VIEW', true);
require __DIR__ . '/../view/dashboard.php';
