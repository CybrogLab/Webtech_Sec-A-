<?php
require_once __DIR__ . '/auth.php';
if (findora_user()) {
    open_dashboard();
}
$error = '';
$success = '';
$selectedRole = in_array($_GET['role'] ?? '', ['owner', 'finder'], true) ? $_GET['role'] : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $country = trim($_POST['country'] ?? 'Bangladesh');
    $city = trim($_POST['city'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    if (!in_array($role, ['owner', 'finder'], true)) {
        $error = 'Choose Owner or Finder. Officer accounts require an application and Moderator approval.';
    } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $error = 'Name must contain 2-100 characters.';
    } elseif (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif ($phone !== '' && !validPhone($phone)) {
        $error = 'Enter a valid phone number.';
    } elseif (
        $role === 'owner' &&
        ($country === '' || mb_strlen($country) > 60 || $city === '' || mb_strlen($city) > 80)
    ) {
        $error = 'Enter a country and city.';
    } elseif (
        strlen($password) < 8 ||
        !preg_match('/[A-Za-z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ) {
        $error = 'Password must be at least 8 characters and contain letters and numbers.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $db = findora_db();
        try {
            registerMember($db, $name, $email, $phone, $password, $role, $country, $city);
            findora_flash('Your account has been created. Please log in.');
            header('Location: login.php?role=' . $role);
            exit();
        } catch (Throwable $e) {
            error_log('[Findora signup] ' . $e->getMessage());
            $error =
                $e instanceof mysqli_sql_exception && $e->getCode() === 1062
                    ? 'This email address is already registered.'
                    : 'Account could not be created. Check the database schema and try again.';
        }
    }
}

$form = $_POST;
define('FINDORA_VIEW', true);
require __DIR__ . '/../view/signup.php';
