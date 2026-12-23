<?php
require_once __DIR__ . '/../../common/control/auth.php';
$admin = findora_require_role('moderator');
$db = findora_db();
require_once __DIR__ . '/../model/Settings.php';
$keyPrefix = 'moderator_' . $admin['user_id'] . '_';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $theme = $_POST['theme'] ?? 'dark';
    $accent = $_POST['accent'] ?? 'red';
    $density = $_POST['density'] ?? 'comfortable';
    if (
        !in_array($theme, ['dark', 'light'], true) ||
        !in_array($accent, ['red', 'orange', 'teal'], true) ||
        !in_array($density, ['comfortable', 'compact'], true)
    ) {
        $message = 'Invalid preference selection.';
    } else {
        foreach (['theme' => $theme, 'accent' => $accent, 'density' => $density] as $k => $v) {
            $key = $keyPrefix . $k;
            savePreference($db, $key, $v);
        }
        $message = 'Moderator appearance preferences saved to MySQL.';
    }
}
require_once __DIR__ . '/../model/AdminModel.php';
$values = (new AdminModel($db))->getModeratorSettings((int) $admin['user_id']);

define('FINDORA_VIEW', true);
require __DIR__ . '/../view/settings.php';
