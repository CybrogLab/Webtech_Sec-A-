<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
require_once('../model/report lost db.php');

$mydb = new mydb();
$conn = $mydb->openConn();

$itemname = $category = $description = $datelost = $location = "";
$itemnameErr = $categoryErr = $descriptionErr = $datelostErr = $locationErr = $imageErr = "";
$message = "";
$messageColor = "red";

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $itemname    = test_input($_POST["itemname"] ?? "");
    $category    = test_input($_POST["category"] ?? "");
    $description = test_input($_POST["description"] ?? "");
    $datelost    = test_input($_POST["datelost"] ?? "");
    $location    = test_input($_POST["location"] ?? "");
    $image       = $_FILES["image"]["name"] ?? "";

    if (empty($itemname) && empty($category) && empty($description) &&
        empty($datelost) && empty($location) && empty($image)) {

        $messageColor = "red";
        $message = "All fields must be filled out";
    } else {
        if (empty($itemname)) {
            $itemnameErr = "Item name is required";
        } elseif (!preg_match("/^[A-Za-z ]+$/", $itemname)) {
            $itemnameErr = "Item name should contain only letters";
        }

        if (empty($category)) {
            $categoryErr = "Please select a category";
        }

        if (empty($description)) {
            $descriptionErr = "Description is required";
        }

        if (empty($datelost)) {
            $datelostErr = "Date lost is required";
        }

        if (empty($location)) {
            $locationErr = "Location lost is required";
        }

        if (empty($image)) {
            $imageErr = "Image is required";
        }

        if (empty($itemnameErr) && empty($categoryErr) && empty($descriptionErr) &&
            empty($datelostErr) && empty($locationErr) && empty($imageErr)) {

            insertLostItem($conn, "lost_items", $itemname, $category, $description, $datelost, $location, $image, $_FILES["image"]["tmp_name"] ?? "");

            $messageColor = "green";
            $message = "Report Submitted Successfully!";
        } else {
            $messageColor = "red";
            $message = "Please correct the errors above";
        }
    }

    if (!empty($itemnameErr))    $itemnameErr    = "<p style='color: red;'>$itemnameErr</p>";
    if (!empty($categoryErr))    $categoryErr    = "<p style='color: red;'>$categoryErr</p>";
    if (!empty($descriptionErr)) $descriptionErr = "<p style='color: red;'>$descriptionErr</p>";
    if (!empty($datelostErr))    $datelostErr    = "<p style='color: red;'>$datelostErr</p>";
    if (!empty($locationErr))    $locationErr    = "<p style='color: red;'>$locationErr</p>";
    if (!empty($imageErr))       $imageErr       = "<p style='color: red;'>$imageErr</p>";
    if (!empty($message))        $message        = "<p style='color: $messageColor; font-weight: bold;'>$message</p>";

    header('Content-Type: application/json');
    echo json_encode(array(
        "itemnameErr"    => $itemnameErr,
        "categoryErr"    => $categoryErr,
        "descriptionErr" => $descriptionErr,
        "datelostErr"    => $datelostErr,
        "locationErr"    => $locationErr,
        "imageErr"       => $imageErr,
        "message"        => $message
    ));
}

$mydb->closeConn($conn);
?>