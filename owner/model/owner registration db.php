<?php
require_once('db.php');

function insertOwner($conn, $table, $fname, $email, $pn, $country, $city, $pp, $tmp_name, $pass)
{
    $upload_path = "../uploads/" . $pp;
    move_uploaded_file($tmp_name, $upload_path);

    $sql = "INSERT INTO $table (full_name, email, phone, country, city, profile_picture, password)
            VALUES ('$fname', '$email', '$pn', '$country', '$city', '$pp', '$pass')";

    if ($conn->query($sql)) {
        return $conn->insert_id;
    }

    return false;
}
?>