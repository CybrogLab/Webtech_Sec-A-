<?php require_once __DIR__ . '/auth.php';
$user = findora_user();
define('FINDORA_VIEW', true);
require __DIR__ . '/../view/home.php';
