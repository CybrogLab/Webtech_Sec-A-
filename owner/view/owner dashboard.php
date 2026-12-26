<?php
require_once('../model/dashboard db.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>ITEM OWNER DASHBOARD</title>
    <link rel="stylesheet" href="../css/owner%20dashboard.css">
</head>
<body>

    <div class="header">
        <h1>Lost &amp; Found</h1>
    </div>

    <div class="menu">
        <a href="owner%20dashboard.php">Dashboard</a>
        <a href="report%20lost.php">Report Lost</a>
        <a href="lost%20item.php">My Lost Items</a>
        <a href="matches.php">Matches</a>
        <a href="submit%20claim.php">Submit Claim</a>
        <a href="update%20profile.php">Update Profile</a>
        <a href="../control/logout.php">Logout</a>
    </div>

    <div class="content">
        <fieldset>
            <h2>Welcome Back!</h2>
            <p>Here's an overview of your lost items and activities.</p>
        </fieldset>

        <fieldset>
            <legend>Overview</legend>
            <table border="1" cellpadding="10">
                <tr>
                    <th>Lost Items Reported</th>
                    <th>Claims Submitted</th>
                </tr>
                <tr>
                    <td><?php echo $lostCount; ?></td>
                    <td><?php echo $claimCount; ?></td>
                </tr>
            </table>
        </fieldset>

        <fieldset>
            <legend>Recent Activity</legend>
            <?php
            if (count($recentItems) > 0) {
                for ($i = 0; $i < count($recentItems); $i++) {
                    echo "<p>You reported a lost item \"" . $recentItems[$i]['item_name'] . "\" (" . $recentItems[$i]['date_lost'] . ").</p>";
                    if ($i < count($recentItems) - 1) {
                        echo "<hr>";
                    }
                }
            } else {
                echo "<p>No recent lost items found.</p>";
            }

            if (count($recentItems) > 0 && count($recentClaims) > 0) {
                echo "<hr>";
            }

            if (count($recentClaims) > 0) {
                for ($i = 0; $i < count($recentClaims); $i++) {
                    echo "<p>You submitted a claim for \"" . $recentClaims[$i]['found_item_id'] . "\".</p>";
                    if ($i < count($recentClaims) - 1) {
                        echo "<hr>";
                    }
                }
            } else {
                echo "<p>No recent claims found.</p>";
            }
            ?>
        </fieldset>
    </div>

</body>
</html>