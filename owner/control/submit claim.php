<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
require_once('../model/submit claim db.php');

$mydb = new mydb();
$conn = $mydb->openConn();

$itemid = $information = "";
$itemidErr = $proofErr = $informationErr = "";
$message = "";
$messageColor = "red";

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $itemid      = test_input($_POST["itemid"] ?? "");
    $information = test_input($_POST["information"] ?? "");
    $proof       = $_FILES["proof"]["name"] ?? "";

    if (empty($itemid) && empty($proof) && empty($information)) {

        $messageColor = "red";
        $message = "All fields must be filled out";
    } else {
        if (empty($itemid)) {
            $itemidErr = "Found item name is required";
        } elseif (!preg_match("/^[A-Za-z ]+$/", $itemid)) {
            $itemidErr = "Found item name should contain only letters";
        }

        if (empty($proof)) {
            $proofErr = "Proof of ownership is required";
        }

        if (empty($information)) {
            $informationErr = "Additional information is required";
        }

        if (empty($itemidErr) && empty($proofErr) && empty($informationErr)) {
            move_uploaded_file($_FILES["proof"]["tmp_name"], "../uploads/" . $proof);
            insertClaim($conn, "claims", $itemid, $proof, $information);

            setcookie("last_claim", $itemid, [
                "expires"  => time() + (86400 * 30),
                "path"     => "/",
                "secure"   => true,
                "httponly" => true,
                "samesite" => "Lax",
            ]);

            $messageColor = "green";
            $message = "Claim Submitted Successfully!";
        } else {
            $messageColor = "red";
            $message = "Please correct the errors above";
        }
    }

    if (!empty($itemidErr))      $itemidErr      = "<p style='color: red;'>$itemidErr</p>";
    if (!empty($proofErr))       $proofErr       = "<p style='color: red;'>$proofErr</p>";
    if (!empty($informationErr)) $informationErr = "<p style='color: red;'>$informationErr</p>";
    if (!empty($message))        $message        = "<p style='color: $messageColor; font-weight: bold;'>$message</p>";

    header('Content-Type: application/json');
    echo json_encode(array(
        "itemidErr"      => $itemidErr,
        "proofErr"       => $proofErr,
        "informationErr" => $informationErr,
        "message"        => $message
    ));
}

$mydb->closeConn($conn);
?>