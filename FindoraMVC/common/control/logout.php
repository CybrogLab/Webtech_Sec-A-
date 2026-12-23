<?php
require_once __DIR__ . '/auth.php';
$user = findora_user();
if ($user) {
    findora_log('logout', 'user', (string) ($user['user_code'] ?? $user['user_id']), 'User signed out');
}
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();
header('Location: login.php');
exit();
