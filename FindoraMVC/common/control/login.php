<?php
require_once __DIR__ . '/auth.php';
if (findora_user()) {
    open_dashboard();
}
$roles = [
    'owner' => 'Owner',
    'finder' => 'Finder',
    'officer' => 'Local Officer',
    'moderator' => 'Platform Moderator'
];
$selected = $_GET['role'] ?? ($_COOKIE['findora_role'] ?? '');
if (!isset($roles[$selected])) {
    $selected = '';
}
$error = '';
$flash = findora_take_flash();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Enter a valid email address and password.';
    } else {
        try {
            $db = findora_db();
            $u = accountByEmail($db, $email);
            if (!$u || !password_verify($password, $u['password_hash'])) {
                $error = 'Check your email and password. Officer accounts require approval.';
            } elseif ($selected !== '' && $selected !== $u['role']) {
                $error = 'Choose the login for your registered role.';
            } elseif ($u['status'] !== 'active') {
                $error = 'Your account is not active. Contact the Platform Moderator.';
            } else {
                session_regenerate_id(true);
                $session = [
                    'user_id' => (int) $u['id'],
                    'user_code' => $u['user_code'],
                    'name' => $u['name'],
                    'email' => $u['email'],
                    'phone' => $u['phone'],
                    'role' => $u['role']
                ];
                if ($u['role'] === 'owner') {
                    $row = ownerProfileId($db, $u);
                    if (!$row) {
                        $error = 'Owner profile is missing. Contact the Moderator.';
                    } else {
                        $session['owner_id'] = (int) $row['id'];
                    }
                }
                if ($u['role'] === 'finder') {
                    $row = finderProfileId($db, $u);
                    if (!$row) {
                        $error = 'Finder profile is missing. Contact the Moderator.';
                    } else {
                        $session['finder_id'] = (int) $row['id'];
                    }
                }
                if ($error === '') {
                    $_SESSION['findora_user'] = $session;
                    findora_log('login', 'user', $u['user_code'] ?? (string) $u['id'], 'User signed in');
                    preference('findora_role', $u['role']);
                    open_dashboard();
                }
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = 'Unable to sign in. Check the database connection.';
        }
    }
}

$form = $_POST;
define('FINDORA_VIEW', true);
require __DIR__ . '/../view/login.php';
