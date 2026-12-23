<?php
require_once __DIR__ . '/../../common/control/auth.php';
$user = findora_require_role('finder');
require_once __DIR__ . '/../../common/model/WorkflowModel.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: report-found.php');
    exit();
}
$name = trim($_POST['itemname'] ?? '');
$cat = trim($_POST['category'] ?? '');
$date = trim($_POST['datefound'] ?? '');
$location = trim($_POST['location'] ?? '');
$desc = trim($_POST['description'] ?? '');
$errors = [];
if (mb_strlen($name) < 2 || mb_strlen($name) > 150) {
    $errors[] = 'Item name must contain 2-150 characters.';
}
$valid = array_column(activeCategories(), 'category_name');
if (!in_array($cat, $valid, true)) {
    $errors[] = 'Select a valid category.';
}
$d = DateTime::createFromFormat('Y-m-d', $date);
if (!$d || $d->format('Y-m-d') !== $date || $date > date('Y-m-d')) {
    $errors[] = 'Enter a valid found date.';
}
if ($location === '' || mb_strlen($location) > 180) {
    $errors[] = 'Location is required.';
}
if (mb_strlen($desc) < 10 || mb_strlen($desc) > 2000) {
    $errors[] = 'Description must contain 10-2000 characters.';
}
$image = null;
$file = $_FILES['photo'] ?? null;
if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'Photo must be a valid upload under 2 MB.';
    } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $types = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp'
        ];
        if (!isset($types[$mime]) || !getimagesize($file['tmp_name'])) {
            $errors[] = 'Upload a valid image.';
        } else {
            $image = 'found_' . bin2hex(random_bytes(10)) . '.' . $types[$mime];
        }
    }
}
if ($errors) {
    http_response_code(422);
    define('FINDORA_VIEW', true);
    require __DIR__ . '/../view/errors.php';
    exit();
}
try {
    if ($image) {
        $dir = __DIR__ . '/../uploads';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $image)) {
            throw new RuntimeException('Image could not be saved.');
        }
    }
    $wf = new WorkflowModel(findora_db());
    $code = $wf->createFoundItem((int) $user['finder_id'], [
        'name' => $name,
        'category' => $cat,
        'description' => $desc,
        'date' => $date,
        'location' => $location,
        'image' => $image
    ]);
    findora_flash('Found item saved successfully. Reference: ' . $code);
    header('Location: my-found-items.php');
    exit();
} catch (Throwable $e) {
    if ($image && is_file(__DIR__ . '/../uploads/' . $image)) {
        unlink(__DIR__ . '/../uploads/' . $image);
    }
    error_log($e->getMessage());
    http_response_code(500);
    exit('The found item could not be saved. Check the database and try again.');
}
?>
