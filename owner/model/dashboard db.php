<?php
require_once('db.php');

$mydb = new mydb();
$conn = $mydb->openConn();

$lostCount = 0;
$resLost = $conn->query("SELECT COUNT(*) AS total FROM lost_items");
if ($resLost && $row = $resLost->fetch_assoc()) {
    $lostCount = $row["total"];
}

$claimCount = 0;
$resClaim = $conn->query("SELECT COUNT(*) AS total FROM claims");
if ($resClaim && $row = $resClaim->fetch_assoc()) {
    $claimCount = $row["total"];
}

$recentItems = [];
$resRecent = $conn->query("SELECT item_name, date_lost FROM lost_items ORDER BY id DESC LIMIT 3");
if ($resRecent) {
    $recentItems = $resRecent->fetch_all(MYSQLI_ASSOC);
}

$recentClaims = [];
$resRecentClaim = $conn->query("SELECT * FROM claims ORDER BY id DESC LIMIT 3");
if ($resRecentClaim) {
    $recentClaims = $resRecentClaim->fetch_all(MYSQLI_ASSOC);
}

$mydb->closeConn($conn);
?>