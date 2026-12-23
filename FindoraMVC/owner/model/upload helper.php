<?php
/**
 * Safely stores an uploaded Owner-module file.
 * $allowedMimes maps a detected MIME type to its safe file extension.
 */
function saveOwnerUpload($file, $allowedMimes, $maxBytes = 5242880)
{
    if (!is_array($file) || !isset($file['error'])) {
        return ['success' => false, 'message' => 'Please choose a file.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'The file upload failed. Please try again.'];
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'message' => 'Invalid uploaded file.'];
    }

    if ((int) $file['size'] <= 0 || (int) $file['size'] > $maxBytes) {
        return ['success' => false, 'message' => 'File size must be between 1 byte and 5 MB.'];
    }

    if (!class_exists('finfo')) {
        return [
            'success' => false,
            'message' => 'File validation is unavailable on this PHP setup. Enable the fileinfo extension.'
        ];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset($allowedMimes[$mime])) {
        return ['success' => false, 'message' => 'This file type is not allowed.'];
    }

    $extension = $allowedMimes[$mime];
    $filename = bin2hex(random_bytes(16)) . '.' . $extension;
    if (isset($allowedMimes['application/pdf'])) {
        $filename = 'proof_' . $filename;
    }
    $uploadDirectory = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';

    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
        return ['success' => false, 'message' => 'The upload folder could not be created.'];
    }

    $destination = $uploadDirectory . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return [
            'success' => false,
            'message' => 'The file could not be saved. Check the uploads folder permission.'
        ];
    }

    return ['success' => true, 'filename' => $filename];
}

function deleteOwnerUpload($filename)
{
    if (empty($filename) || basename($filename) !== $filename) {
        return;
    }

    $path = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $filename;
    if (is_file($path)) {
        @unlink($path);
    }
}
?>
