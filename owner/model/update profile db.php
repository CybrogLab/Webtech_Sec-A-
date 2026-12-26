<?php
require_once('db.php');

function getProfileByID($conn, $table, $id) {
    $sql = "SELECT * FROM $table WHERE id='$id'";
    return $conn->query($sql);
}

function updateProfileByID($conn, $table, $fname, $email, $pn, $country, $city, $pp, $pass, $id) {
    if (!empty($pass)) {
        $sql = "UPDATE $table SET full_name='$fname', email='$email', phone='$pn',
                country='$country', city='$city', profile_picture='$pp', password='$pass' WHERE id='$id'";
    } else {
        $sql = "UPDATE $table SET full_name='$fname', email='$email', phone='$pn',
                country='$country', city='$city', profile_picture='$pp' WHERE id='$id'";
    }
    return $conn->query($sql);
}
?>