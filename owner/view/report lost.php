<?php include "../control/report lost.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>REPORT LOST ITEM</title>
    <link rel="stylesheet" href="../css/report%20lost.css">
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
        <form id="lostForm" action="" method="post" enctype="multipart/form-data" novalidate>
            <fieldset>
                <legend>Report a Lost Item</legend>
                <p>Fill in the details below to report your lost belonging.</p>

                <table>
                    <tr>
                        <td><label>Item Name:</label></td>
                        <td>
                            <input type="text" id="itemname" name="itemname" placeholder="Enter item name" size="40" required>
                            <p id="itemnameError"><?php echo $itemnameErr; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label>Category:</label></td>
                        <td>
                            <select id="category" name="category" required>
                                <option value="">Select category</option>
                                <option>Electronics</option>
                                <option>Bag</option>
                                <option>Accessories</option>
                                <option>Documents</option>
                                <option>Others</option>
                            </select>
                            <p id="categoryError"><?php echo $categoryErr; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label>Description:</label></td>
                        <td>
                            <textarea id="description" name="description" placeholder="Describe the item"></textarea>
                            <p id="descriptionError"><?php echo $descriptionErr; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label>Date Lost:</label></td>
                        <td>
                            <input type="date" id="datelost" name="datelost" required>
                            <p id="datelostError"><?php echo $datelostErr; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label>Location Lost:</label></td>
                        <td>
                            <input type="text" id="location" name="location" placeholder="Where did you lose it?" size="40" required>
                            <p id="locationError"><?php echo $locationErr; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label>Upload Image:</label></td>
                        <td>
                            <input type="file" id="image" name="image">
                            <p id="imageError"><?php echo $imageErr; ?></p>
                        </td>
                    </tr>
                </table>

                <p id="message"><?php echo $message; ?></p>

                <br>
                <input type="submit" value="Submit Report" id="b1">
                <input type="reset" value="Cancel" id="b2">
            </fieldset>
        </form>
    </div>

    <script src="../js/report%20lost.js"></script>
</body>
</html>