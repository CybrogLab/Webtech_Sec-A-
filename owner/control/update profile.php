<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
require_once('../model/update profile db.php');

$mydb = new mydb();
$conn = $mydb->openConn();

$id = $_SESSION["user_id"] ?? 1;
$fname = $email = $pn = $country = $city = $pp = "";
$fnameErr = $emailErr = $pnErr = $countryErr = $cityErr = $ppErr = $passErr = $conpassErr = "";
$message = "";
$messageColor = "red";

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

$result = getProfileByID($conn, "owners", $id);
$row = [];
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
}

$fname   = $row["full_name"] ?? "";
$email   = $row["email"] ?? "";
$pn      = $row["phone"] ?? "";
$country = $row["country"] ?? "";
$city    = $row["city"] ?? "";
$pp      = $row["profile_picture"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fname   = test_input($_POST["fname"] ?? "");
    $email   = test_input($_POST["email"] ?? "");
    $pn      = test_input($_POST["phone"] ?? "");
    $country = test_input($_POST["country"] ?? "");
    $city    = test_input($_POST["city"] ?? "");
    $pass    = $_POST["password"] ?? "";
    $conpass = $_POST["confirm_password"] ?? "";
    $newPp   = $_FILES["profile_picture"]["name"] ?? "";

    if (empty($fname)) {
        $fnameErr = "Full Name is required";
    } elseif (!preg_match("/^[A-Za-z ]+$/", $fname)) {
        $fnameErr = "Name should contain only letters";
    }

    if (empty($email)) {
        $emailErr = "Email Address is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match("/^[^\s@]+@[^\s@]+\.[^\s@]+$/", $email)) {
        $emailErr = "Enter a valid email address";
    }

    if (empty($pn)) {
        $pnErr = "Phone Number is required";
    } elseif (!preg_match("/^[0-9]+$/", $pn)) {
        $pnErr = "Phone number should contain only numbers";
    } elseif (!preg_match("/^01[3-9]\d{8}$/", $pn)) {
        $pnErr = "Enter a valid 11 digit phone number";
    }

    if (empty($country)) {
        $countryErr = "Please select your country";
    }

    if (empty($city)) {
        $cityErr = "City is required";
    } elseif (!preg_match("/^[A-Za-z ]+$/", $city)) {
        $cityErr = "City should contain only letters";
    }

    if (!empty($newPp)) {
        if (!preg_match("/\.(jpg|jpeg|png)$/i", $newPp)) {
            $ppErr = "Only JPG, JPEG or PNG files are allowed";
        }
    }

    if (!empty($pass)) {
        if (strlen($pass) < 6) {
            $passErr = "Password must contain at least 6 characters";
        } elseif (!preg_match("/[0-9]/", $pass)) {
            $passErr = "Password must contain at least one number";
        }
    }

    if (!empty($pass) || !empty($conpass)) {
        if (empty($conpass)) {
            $conpassErr = "Please confirm your password";
        } elseif ($pass !== $conpass) {
            $conpassErr = "Passwords do not match";
        }
    }

    if (empty($fnameErr) && empty($emailErr) && empty($pnErr) && empty($countryErr) &&
        empty($cityErr) && empty($ppErr) && empty($passErr) && empty($conpassErr)) {

        if (!empty($newPp)) {
            move_uploaded_file($_FILES["profile_picture"]["tmp_name"], "../uploads/" . $newPp);
            $ppToSave = $newPp;
        } else {
            $ppToSave = $pp;
        }

        updateProfileByID($conn, "owners", $fname, $email, $pn, $country, $city, $ppToSave, $pass, $id);
        $pp = $ppToSave;

        $messageColor = "green";
        $message = "Profile Updated Successfully!";
    } else {
        $messageColor = "red";
        $message = "Please correct the errors above";
    }

    if (!empty($fnameErr))   $fnameErr   = "<p style='color: red;'>$fnameErr</p>";
    if (!empty($emailErr))   $emailErr   = "<p style='color: red;'>$emailErr</p>";
    if (!empty($pnErr))      $pnErr      = "<p style='color: red;'>$pnErr</p>";
    if (!empty($countryErr)) $countryErr = "<p style='color: red;'>$countryErr</p>";
    if (!empty($cityErr))    $cityErr    = "<p style='color: red;'>$cityErr</p>";
    if (!empty($ppErr))      $ppErr      = "<p style='color: red;'>$ppErr</p>";
    if (!empty($passErr))    $passErr    = "<p style='color: red;'>$passErr</p>";
    if (!empty($conpassErr)) $conpassErr = "<p style='color: red;'>$conpassErr</p>";
    if (!empty($message))    $message    = "<p style='color: $messageColor; font-weight: bold;'>$message</p>";
}

$mydb->closeConn($conn);
?>