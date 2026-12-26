<?php
require_once('../model/lost item db.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>MY LOST ITEMS</title>
    <link rel="stylesheet" href="../css/lost%20item.css">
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
            <h2>My Lost Items</h2>
            <p>View and track all the items you have reported lost.</p>

            <form method="get" action="">
                <input type="text" name="search" placeholder="Search by item name or category" value="<?php echo $search; ?>">
                <input type="submit" value="Search" id="b1">
            </form>
            <br>

            <table>
                <tr>
                    <th>No.</th>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Date Lost</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php
                for ($i = 0; $i < count($rows); $i++) {
                    echo "<tr>";
                    echo "<td>" . ($i + 1) . "</td>";
                    echo "<td>" . $rows[$i]['item_name'] . "</td>";
                    echo "<td>" . $rows[$i]['category'] . "</td>";
                    echo "<td>" . $rows[$i]['date_lost'] . "</td>";
                    echo "<td>" . $rows[$i]['location'] . "</td>";
                    echo "<td>Searching</td>";
                    echo "<td>
                            <form method='post' action='' style='display:inline;'>
                                <input type='hidden' name='delete_id' value='" . $rows[$i]['id'] . "'>
                                <input type='submit' value='Delete' id='b2'>
                            </form>
                          </td>";
                    echo "</tr>";
                }
                ?>
            </table>

            <br>
            <a href="report%20lost.php">
                <input type="button" value="Report New Item" id="b1">
            </a>
        </fieldset>
    </div>

</body>
</html>