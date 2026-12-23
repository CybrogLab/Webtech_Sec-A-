<?php
require_once __DIR__ . '/auth.php';
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) {
    http_response_code(403);
    exit('Run setup on localhost.');
}
$db = findora_db();
$exists = hasModerator($db);
$error = '';
if ($exists) {
    http_response_code(403);
    exit('A Moderator account already exists. Use the normal login page.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    if (
        mb_strlen($name) > 100 ||
        mb_strlen($name) < 2 ||
        strlen($email) > 150 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 12 ||
        $password !== $confirm
    ) {
        $error = 'Enter a name, valid email and matching password with at least 12 characters.';
    } else {
        try {
            $role = createModerator($db, $name, $email, $password);
            findora_flash('Moderator account created. Sign in with your new credentials.');
            header('Location: login.php?role=' . $role);
            exit();
        } catch (Throwable $e) {
            error_log('FINDORA MODERATOR ERROR: ' . $e->getMessage());

            $error = 'Account could not be created. Check that the email is unused.';
        }
    }
}

define('FINDORA_VIEW', true);
require __DIR__ . '/../view/admin_setup.php';
