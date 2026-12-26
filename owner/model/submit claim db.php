<?php
require_once('db.php');

function insertClaim($conn, $table, $itemid, $proof, $information) {
    $sql = "INSERT INTO $table (found_item_id, proof_file, additional_info)
            VALUES ('$itemid', '$proof', '$information')";
    return $conn->query($sql);
}
?>