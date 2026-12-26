<?php include "../control/submit claim.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>SUBMIT CLAIM</title>
    <link rel="stylesheet" href="../css/submit%20claim.css">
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
        <form id="claimForm" action="" method="post" enctype="multipart/form-data" novalidate>
            <fieldset>
                <legend>Submit a Claim</legend>
                <h2>Submit a Claim</h2>
                <p>Provide proof of ownership for the found item.</p>

                <table>
                    <tr>
                        <td><label>Found Item Name:</label></td>
                        <td>
                            <input type="text" id="itemid" name="itemid" placeholder="Enter the item Name" size="40" required>
                            <p id="itemidError"><?php echo $itemidErr; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label>Proof of Ownership:</label></td>
                        <td>
                            <input type="file" id="proof" name="proof" required>
                            <p id="proofError"><?php echo $proofErr; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label>Additional Information:</label></td>
                        <td>
                            <textarea id="information" name="information" placeholder="Any extra details"></textarea>
                            <p id="informationError"><?php echo $informationErr; ?></p>
                        </td>
                    </tr>
                </table>

                <p id="message"><?php echo $message; ?></p>

                <br>
                <input type="submit" value="Submit Claim" id="b1">
                <input type="reset" value="Cancel" id="b2">
            </fieldset>
        </form>
    </div>

    <script src="../js/submit%20claim.js"></script>
</body>
</html>