<?php
require_once __DIR__ . '/../../common/control/auth.php';
$user = findora_require_role('finder');
require_once __DIR__ . '/../model/FinderModel.php';
$p = (new FinderModel(findora_db()))->getProfile((int) $user['finder_id']);
$flash = findora_take_flash();

define('FINDORA_VIEW', true);
require __DIR__ . '/../view/profile-page.php';
