<?php
session_start();
require_once('../model/db.php');
require_once('../model/owner registration db.php');

$mydb = new mydb();
$conn = $mydb->openConn();

$fname = $email = $pn = $country = $city = "";
$fnameErr = $emailErr = $pnErr = $countryErr = $cityErr = $ppErr = $passErr = $conpassErr = $tcErr = "";
$message = "";
$messageColor = "red";

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fname   = test_input($_POST["fname"] ?? "");
    $email   = test_input($_POST["email"] ?? "");
    $pn      = test_input($_POST["pn"] ?? "");
    $country = test_input($_POST["country"] ?? "");
    $city    = test_input($_POST["city"] ?? "");
    $pass    = $_POST["pass"] ?? "";
    $conpass = $_POST["conpass"] ?? "";
    $pp      = $_FILES["pp"]["name"] ?? "";

    if (empty($fname) && empty($email) && empty($pn) &&
        empty($country) && empty($city) && empty($pp) &&
        empty($pass) && empty($conpass) && !isset($_POST["tc"])) {

        $messageColor = "red";
        $message = "All fields must be filled out";
    } else {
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

        if (empty($pp)) {
            $ppErr = "Profile Picture is required";
        } elseif (!preg_match("/\.(jpg|jpeg|png)$/i", $pp)) {
            $ppErr = "Only JPG, JPEG or PNG files are allowed";
        }

        if (empty($pass)) {
            $passErr = "Password is required";
        } elseif (strlen($pass) < 6) {
            $passErr = "Password must contain at least 6 characters";
        } elseif (!preg_match("/[0-9]/", $pass)) {
            $passErr = "Password must contain at least one number";
        }

        if (empty($conpass)) {
            $conpassErr = "Please confirm your password";
        } elseif ($pass !== $conpass) {
            $conpassErr = "Passwords do not match";
        }

        if (!isset($_POST["tc"])) {
            $tcErr = "You must agree to the Terms and Conditions";
        }

        if (empty($fnameErr) && empty($emailErr) && empty($pnErr) && empty($countryErr) && 
            empty($cityErr) && empty($ppErr) && empty($passErr) && empty($conpassErr) && empty($tcErr)) {
            
            $newId = insertOwner($conn, "owners", $fname, $email, $pn, $country, $city, $pp, $_FILES["pp"]["tmp_name"], $pass);

            if ($newId) {
                $_SESSION["user_id"] = $newId;
                $messageColor = "green";
                $message = "Registration Successful!";
            } else {
                $messageColor = "red";
                $message = "Registration failed. Please try again.";
            }
        } else {
            $messageColor = "red";
            $message = "Please correct the errors above";
        }
    }

    if (!empty($fnameErr))   $fnameErr   = "<p style='color: red;'>$fnameErr</p>";
    if (!empty($emailErr))   $emailErr   = "<p style='color: red;'>$emailErr</p>";
    if (!empty($pnErr))      $pnErr      = "<p style='color: red;'>$pnErr</p>";
    if (!empty($countryErr)) $countryErr = "<p style='color: red;'>$countryErr</p>";
    if (!empty($cityErr))    $cityErr    = "<p style='color: red;'>$cityErr</p>";
    if (!empty($ppErr))      $ppErr      = "<p style='color: red;'>$ppErr</p>";
    if (!empty($passErr))    $passErr    = "<p style='color: red;'>$passErr</p>";
    if (!empty($conpassErr)) $conpassErr = "<p style='color: red;'>$conpassErr</p>";
    if (!empty($tcErr))      $tcErr      = "<p style='color: red;'>$tcErr</p>";
    if (!empty($message))    $message    = "<p style='color: $messageColor; font-weight: bold;'>$message</p>";
}

$mydb->closeConn($conn);
?>