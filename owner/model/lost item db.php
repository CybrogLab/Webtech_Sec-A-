<?php
require_once('db.php');

$mydb = new mydb();
$conn = $mydb->openConn();

if (isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $conn->query("DELETE FROM lost_items WHERE id = '$delete_id'");
}

$search = trim($_GET['search'] ?? "");
if ($search != "") {
    $result = $conn->query("SELECT * FROM lost_items WHERE item_name LIKE '%$search%' OR category LIKE '%$search%'");
} else {
    $result = $mydb->getLostItems($conn, "lost_items");
}

$rows = $result->fetch_all(MYSQLI_ASSOC);
$mydb->closeConn($conn);
?>