<?php
require_once __DIR__ . '/../../common/control/auth.php';
$user = findora_require_role('finder');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: profile-page.php');
    exit();
}
$name = trim($_POST['fullname'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$phone = trim($_POST['phone'] ?? '');
if (
    mb_strlen($name) < 2 ||
    mb_strlen($name) > 100 ||
    strlen($email) > 150 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !validPhone($phone)
) {
    findora_flash('Enter a valid name, email and phone.', 'error');
    header('Location: profile-page.php');
    exit();
}
try {
    $db = findora_db();
    require_once __DIR__ . '/../model/FinderModel.php';
    (new FinderModel($db))->updateProfile((int) $user['finder_id'], $name, $email, $phone);
    $_SESSION['findora_user']['name'] = $name;
    $_SESSION['findora_user']['email'] = $email;
    findora_flash('Profile updated successfully.');
} catch (Throwable $e) {
    findora_flash('Profile could not be updated. The email may already be registered.', 'error');
}
header('Location: profile-page.php');
exit();
?>
