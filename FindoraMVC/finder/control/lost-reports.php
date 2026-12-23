<?php
require_once __DIR__ . '/../../common/control/auth.php';
$user = findora_require_role('finder');
require_once __DIR__ . '/../model/FinderModel.php';
$search = trim($_GET['search'] ?? '');
$rows = (new FinderModel(findora_db()))->getLostReports($search);
define('FINDORA_VIEW', true);
require __DIR__ . '/../view/lost-reports.php';
