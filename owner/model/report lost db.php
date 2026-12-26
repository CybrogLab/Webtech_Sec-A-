<?php
require_once('db.php');

function insertLostItem($conn, $table, $itemname, $category, $description, $datelost, $location, $image, $tmp_name) {
    if (!empty($image) && !empty($tmp_name)) {
        move_uploaded_file($tmp_name, "../uploads/" . $image);
    }

    $sql = "INSERT INTO $table (item_name, category, description, date_lost, location, image)
            VALUES ('$itemname', '$category', '$description', '$datelost', '$location', '$image')";

    return $conn->query($sql);
}
?>