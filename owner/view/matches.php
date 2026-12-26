<!DOCTYPE html>
<html>
<head>
    <title>POSSIBLE MATCHES</title>
    <link rel="stylesheet" href="../css/matches.css">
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
            <h2>Possible Matches</h2>
            <p>These found items might match your lost belongings.</p>

            <table>
                <tr>
                    <th>Item Name</th>
                    <th>Found Location</th>
                    <th>Found Date</th>
                    <th>Similarity</th>
                    <th>Action</th>
                </tr>
                <tr>
                    <td>Blue Backpack</td>
                    <td>Library</td>
                    <td>22-Apr-2026</td>
                    <td>High</td>
                    <td>
                        <a href="submit%20claim.php">
                            <input type="button" value="Submit Claim" id="b1">
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>Wireless Earbuds</td>
                    <td>Student Center</td>
                    <td>21-Apr-2026</td>
                    <td>Medium</td>
                    <td>
                        <a href="submit%20claim.php">
                            <input type="button" value="Submit Claim" id="b1">
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>Analog Watch</td>
                    <td>Cafeteria</td>
                    <td>18-Apr-2026</td>
                    <td>Low</td>
                    <td>
                        <a href="submit%20claim.php">
                            <input type="button" value="Submit Claim" id="b1">
                        </a>
                    </td>
                </tr>
            </table>
        </fieldset>
    </div>

</body>
</html>