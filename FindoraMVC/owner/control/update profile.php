<?php
require_once __DIR__ . '/../model/OwnerModel.php';
$root = dirname(__DIR__, 2);
require_once $root . '/common/control/auth.php';
$user = findora_require_role('owner');
require_once __DIR__ . '/../model/upload helper.php';
$db = findora_db();
$profile = ownerProfile($db, $user);
$fname = $profile['full_name'] ?? $user['name'];
$email = $profile['email'] ?? $user['email'];
$pn = $profile['phone'] ?? '';
$country = $profile['country'] ?? 'Bangladesh';
$city = $profile['city'] ?? '';
$pp = $profile['profile_picture'] ?? '';
$fnameErr = $emailErr = $pnErr = $countryErr = $cityErr = $ppErr = $passErr = $conpassErr = '';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = trim($_POST['fname'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pn = trim($_POST['phone'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $pass = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    if (mb_strlen($fname) < 2 || mb_strlen($fname) > 100) {
        $fnameErr = 'Enter your name.';
    }
    if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = 'Enter a valid email.';
    }
    if (!validPhone($pn)) {
        $pnErr = 'Enter a valid phone number.';
    }
    if ($country === '' || mb_strlen($country) > 60) {
        $countryErr = 'Enter your country.';
    }
    if ($city === '' || mb_strlen($city) > 80) {
        $cityErr = 'Enter your city.';
    }
    if (
        $pass !== '' &&
        (strlen($pass) < 8 || !preg_match('/[a-z]/i', $pass) || !preg_match('/[0-9]/', $pass))
    ) {
        $passErr = 'Use 8 or more characters including letters and numbers.';
    }
    if ($pass !== $confirm) {
        $conpassErr = 'Passwords do not match.';
    }
    $newPic = $pp;
    $hasPic =
        isset($_FILES['profile_picture']) &&
        ($_FILES['profile_picture']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    if (
        $hasPic &&
        !$fnameErr &&
        !$emailErr &&
        !$pnErr &&
        !$countryErr &&
        !$cityErr &&
        !$passErr &&
        !$conpassErr
    ) {
        $up = saveOwnerUpload($_FILES['profile_picture'], ['image/jpeg' => 'jpg', 'image/png' => 'png']);
        if (!$up['success']) {
            $ppErr = $up['message'];
        } else {
            $newPic = $up['filename'];
        }
    }
    if (
        !$fnameErr &&
        !$emailErr &&
        !$pnErr &&
        !$countryErr &&
        !$cityErr &&
        !$passErr &&
        !$conpassErr &&
        !$ppErr
    ) {
        try {
            saveOwner($db, $user, $fname, $email, $pn, $country, $city, $newPic, $pass);
            $_SESSION['findora_user']['name'] = $fname;
            $_SESSION['findora_user']['email'] = $email;
            $pp = $newPic;
            $message = 'Profile updated successfully.';
        } catch (Throwable $e) {
            if ($hasPic && $newPic !== $pp) {
                deleteOwnerUpload($newPic);
            }
            $message = 'Profile could not be updated. Check whether the email is already in use.';
        }
    }
}

define('FINDORA_VIEW', true);
require __DIR__ . '/../view/update profile.php';
