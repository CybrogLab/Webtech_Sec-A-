<?php
require_once __DIR__ . '/../../common/control/auth.php';
$user = findora_require_role('finder');
$db = findora_db();
$cats = activeCategories();
$flash = findora_take_flash();

define('FINDORA_VIEW', true);
require __DIR__ . '/../view/report-found.php';
