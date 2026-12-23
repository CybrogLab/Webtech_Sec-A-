<?php
require_once __DIR__ . '/../model/OwnerModel.php';
$root = dirname(__DIR__, 2);
require_once $root . '/common/control/auth.php';
$user = findora_require_role('owner');
require_once $root . '/common/model/WorkflowModel.php';
require_once __DIR__ . '/../model/upload helper.php';
$itemname = $category = $description = $datelost = $location = '';
$itemnameErr = $categoryErr = $descriptionErr = $datelostErr = $locationErr = $imageErr = '';
$message = '';
$messageColor = 'red';
$db = findora_db();
$cats = activeCategories();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemname = trim($_POST['itemname'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $datelost = trim($_POST['datelost'] ?? '');
    $location = trim($_POST['location'] ?? '');
    if (mb_strlen($itemname) < 2 || mb_strlen($itemname) > 150) {
        $itemnameErr = 'Enter an item name between 2 and 150 characters.';
    }
    $validCats = array_column($cats, 'category_name');
    if (!in_array($category, $validCats, true)) {
        $categoryErr = 'Select a current category.';
    }
    if (mb_strlen($description) < 10 || mb_strlen($description) > 2000) {
        $descriptionErr = 'Description must contain 10-2000 characters.';
    }
    $d = DateTime::createFromFormat('Y-m-d', $datelost);
    if (!$d || $d->format('Y-m-d') !== $datelost || $datelost > date('Y-m-d')) {
        $datelostErr = 'Enter a valid date that is not in the future.';
    }
    if ($location === '' || mb_strlen($location) > 180) {
        $locationErr = 'Location is required (up to 180 characters).';
    }
    $image = null;
    $file = $_FILES['image'] ?? null;
    if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $up = saveOwnerUpload($file, ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp']);
        if (!$up['success']) {
            $imageErr = $up['message'];
        } else {
            $image = $up['filename'];
        }
    }
    if (
        !$itemnameErr &&
        !$categoryErr &&
        !$descriptionErr &&
        !$datelostErr &&
        !$locationErr &&
        !$imageErr
    ) {
        try {
            $wf = new WorkflowModel($db);
            $code = $wf->createLostItem((int) $user['owner_id'], [
                'name' => $itemname,
                'category' => $category,
                'description' => $description,
                'date' => $datelost,
                'location' => $location,
                'image' => $image
            ]);
            findora_flash('Lost item report submitted successfully. Reference: ' . $code);
            header('Location: lost%20item.php');
            exit();
        } catch (Throwable $e) {
            if ($image) {
                deleteOwnerUpload($image);
            }
            error_log('[Findora lost report] ' . $e->getMessage());
            $message = 'The report could not be saved. Please check the database and try again.';
        }
    } else {
        if ($image) {
            deleteOwnerUpload($image);
        }
        $message = 'Please correct the highlighted errors.';
    }
}

define('FINDORA_VIEW', true);
require __DIR__ . '/../view/report lost.php';
