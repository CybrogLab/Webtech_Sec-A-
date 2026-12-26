<?php include "../control/update profile.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>UPDATE PROFILE</title>
    <link rel="stylesheet" href="../css/update%20profile.css">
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
        <h2>UPDATE PROFILE</h2>
        <p>Edit Your Account Information</p>

        <form id="updateForm" method="post" action="" enctype="multipart/form-data">
            
            <fieldset>
                <legend>Personal Information</legend>

                Full Name:
                <input type="text" id="fname" name="fname" placeholder="Enter Your Full Name" value="<?php echo $fname; ?>" disabled>
                <button type="button">Edit</button>
                <p id="fnameError"><?php echo $fnameErr; ?></p>

                Email Address:
                <input type="email" id="email" name="email" placeholder="Enter Your Email" value="<?php echo $email; ?>" disabled>
                <button type="button">Edit</button>
                <p id="emailError"><?php echo $emailErr; ?></p>

                Phone Number:
                <input type="text" id="pn" name="phone" placeholder="Enter Your Phone Number" value="<?php echo $pn; ?>" disabled>
                <button type="button">Edit</button>
                <p id="pnError"><?php echo $pnErr; ?></p>

                Country:
                <select id="country" name="country" disabled>
                    <option value="">Select Your Country</option>
                    <option value="Bangladesh" <?php if ($country == "Bangladesh") echo "selected"; ?>>Bangladesh</option>
                    <option value="India" <?php if ($country == "India") echo "selected"; ?>>India</option>
                    <option value="USA" <?php if ($country == "USA") echo "selected"; ?>>USA</option>
                </select>
                <button type="button">Edit</button>
                <p id="countryError"><?php echo $countryErr; ?></p>

                City:
                <input type="text" id="city" name="city" placeholder="Enter Your City" value="<?php echo $city; ?>" disabled>
                <button type="button">Edit</button>
                <p id="cityError"><?php echo $cityErr; ?></p>

                Profile Picture:
                <input type="file" id="pp" name="profile_picture" disabled>
                <button type="button">Edit</button>
                <p id="ppError"><?php echo $ppErr; ?></p>
            </fieldset>

            <br>

            <fieldset>
                <legend>Security</legend>

                Password:
                <input type="password" id="pass" name="password" placeholder="Enter New Password" disabled>
                <button type="button">Edit</button>
                <p id="passError"><?php echo $passErr; ?></p>

                Confirm Password:
                <input type="password" id="conpass" name="confirm_password" placeholder="Confirm New Password" disabled>
                <p id="conpassError"><?php echo $conpassErr; ?></p>
            </fieldset>

            <br>

            <p id="message"><?php echo $message; ?></p>

            <input type="submit" id="b1" name="update" value="Update Profile">
            <input type="reset" id="b2" value="Cancel">

        </form>
    </div>

    <script src="../js/update%20profile.js"></script>
</body>
</html>