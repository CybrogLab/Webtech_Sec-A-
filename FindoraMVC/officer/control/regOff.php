<?php
// Officer registration validation and database insert. Approval is required before login.
$root = dirname(__DIR__, 2);
require_once $root . '/common/control/auth.php';
require_once dirname(__DIR__) . '/model/OfficerModel.php';
$fullnameErr = $emailErr = $numberErr = $employeeidErr = $orgnameErr = $orgtypeErr = $designationErr = $orgaddressErr = $documentErr = $passErr = $cpassErr = $rdErr =
    '';
$fullname = $email = $number = $employeeid = $orgname = $orgtype = $designation = $orgaddress = '';
$message = '';
$messageColor = 'red';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $number = trim($_POST['number'] ?? '');
    $employeeid = trim($_POST['employeeid'] ?? '');
    $orgname = trim($_POST['orgname'] ?? '');
    $orgtype = trim($_POST['orgtype'] ?? '');
    $designation = trim($_POST['designation'] ?? '');
    $orgaddress = trim($_POST['orgaddress'] ?? '');
    $pass = $_POST['pass'] ?? '';
    $cpass = $_POST['cpass'] ?? '';

    if (!preg_match("/^[A-Za-z][A-Za-z .'-]{2,99}$/", $fullname)) {
        $fullnameErr = 'Enter a valid full name (at least 3 characters).';
    }
    if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = 'Enter a valid email address.';
    }
    if (!preg_match('/^[0-9]{11}$/', $number)) {
        $numberErr = 'Phone number must contain exactly 11 digits.';
    }
    if (!preg_match('/^[A-Za-z0-9-]{2,60}$/', $employeeid)) {
        $employeeidErr = 'Employee ID must contain 2-60 letters, numbers or hyphens.';
    }
    if ($orgname === '' || mb_strlen($orgname) > 150) {
        $orgnameErr = 'Organization name is required (up to 150 characters).';
    }
    if (!in_array($orgtype, ['school', 'college', 'university'], true)) {
        $orgtypeErr = 'Choose a valid organization type.';
    }
    if ($designation === '' || mb_strlen($designation) > 100) {
        $designationErr = 'Department / Designation is required (up to 100 characters).';
    }
    if ($orgaddress === '' || mb_strlen($orgaddress) > 1000) {
        $orgaddressErr = 'Organization address is required.';
    }
    if (strlen($pass) < 8 || !preg_match('/[0-9]/', $pass)) {
        $passErr = 'Password must contain at least 8 characters and one number.';
    }
    if ($cpass === '' || $cpass !== $pass) {
        $cpassErr = 'Passwords must match.';
    }
    if (!isset($_POST['rd'])) {
        $rdErr = 'You must agree to the terms and conditions.';
    }

    $upload = $_FILES['document'] ?? null;
    $storedDocument = '';
    if (!$upload || $upload['error'] === UPLOAD_ERR_NO_FILE) {
        $documentErr = 'Authorization document is required.';
    } elseif ($upload['error'] !== UPLOAD_ERR_OK) {
        $documentErr = 'File upload failed.';
    } elseif ($upload['size'] > 5 * 1024 * 1024) {
        $documentErr = 'Document must be 5 MB or smaller.';
    } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($upload['tmp_name']);
        $types = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
        if (!isset($types[$mime])) {
            $documentErr = 'Only PDF, JPG and PNG files are allowed.';
        } else {
            $storedDocument = 'officer_' . bin2hex(random_bytes(8)) . '.' . $types[$mime];
        }
    }

    $errors = [
        $fullnameErr,
        $emailErr,
        $numberErr,
        $employeeidErr,
        $orgnameErr,
        $orgtypeErr,
        $designationErr,
        $orgaddressErr,
        $documentErr,
        $passErr,
        $cpassErr,
        $rdErr
    ];
    if (!array_filter($errors)) {
        // One email belongs to one Findora account across all roles.
        try {
            $dbCheck = findora_db();
            if (accountByEmail($dbCheck, $email)) {
                $emailErr =
                    'This email already belongs to a Findora account. Use a different email for the Officer application.';
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $emailErr = 'The application database is unavailable. Please try again later.';
        }
    }

    if (
        !array_filter([
            $fullnameErr,
            $emailErr,
            $numberErr,
            $employeeidErr,
            $orgnameErr,
            $orgtypeErr,
            $designationErr,
            $orgaddressErr,
            $documentErr,
            $passErr,
            $cpassErr,
            $rdErr
        ])
    ) {
        $uploadDir = $root . '/officer/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        if (!move_uploaded_file($upload['tmp_name'], $uploadDir . '/' . $storedDocument)) {
            $message = 'Could not save the authorization document.';
        } else {
            try {
                $model = new OfficerModel(findora_db());
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $appCode = $model->submitApplication([
                    'name' => $fullname,
                    'email' => $email,
                    'phone' => $number,
                    'employee_id' => $employeeid,
                    'organization' => $orgname,
                    'org_type' => $orgtype,
                    'designation' => $designation,
                    'address' => $orgaddress,
                    'document' => $storedDocument,
                    'password_hash' => $hash
                ]);
                $message =
                    'Application submitted successfully. Your application is pending administrator approval. Application ID: ' .
                    $appCode;
                $messageColor = 'green';
            } catch (Throwable $e) {
                error_log($e->getMessage());
                @unlink($uploadDir . '/' . $storedDocument);
                $message =
                    'Application could not be saved. Email or Employee ID may already be registered.';
            }
        }
    } else {
        $message = 'Please correct the highlighted errors.';
    }
}
?>
