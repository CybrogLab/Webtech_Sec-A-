<?php include "../control/owner registration.php"; ?>
<!DOCTYPE html>
<html>

<head>
    <title>ITEM OWNER REGISTRATION</title>
    <link rel="stylesheet" href="../css/owner%20registration.css">
</head>

<body>
    <form id="ownerForm" action="" method="post" enctype="multipart/form-data" novalidate>
        <h1>OWNER REGISTRATION</h1>
        <h2>Create Your Account</h2>

        <fieldset>
            <legend>Personal Information</legend>
            <br>

            <table>
                <tr>
                    <td><label>Full Name:</label></td>
                    <td>
                        <input type="text" id="fname" name="fname" placeholder="Enter Your Full Name" size="36">
                        <br>
                        <p id="fnameError"><?php echo $fnameErr; ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label>Email Address:</label></td>
                    <td>
                        <input type="email" id="email" name="email" placeholder="Enter Your Email" size="36">
                        <br>
                        <p id="emailError"><?php echo $emailErr; ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label>Phone Number:</label></td>
                    <td>
                        <input type="tel" id="pn" name="pn" placeholder="Enter Your Phone Number" size="36">
                        <br>
                        <p id="pnError"><?php echo $pnErr; ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label>Country:</label></td>
                    <td>
                        <select id="country" name="country">
                            <option value="">Select Your Country</option>
                            <option value="Bangladesh">Bangladesh</option>
                            <option value="India">India</option>
                            <option value="Pakistan">Pakistan</option>
                            <option value="Nepal">Nepal</option>
                        </select>
                        <br>
                        <p id="countryError"><?php echo $countryErr; ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label>City:</label></td>
                    <td>
                        <input type="text" id="city" name="city" placeholder="Enter Your City" size="36">
                        <br>
                        <p id="cityError"><?php echo $cityErr; ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label>Profile Picture:</label></td>
                    <td>
                        <input type="file" id="pp" name="pp">
                        <br>
                        <p id="ppError"><?php echo $ppErr; ?></p>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>
        <br>

        <fieldset>
            <legend>Security</legend>

            <table>
                <tr>
                    <td><label>Password:</label></td>
                    <td>
                        <input type="password" id="pass" name="pass" placeholder="Enter Your Password" size="36">
                        <br>
                        <p id="passError"><?php echo $passErr; ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label>Confirm Password:</label></td>
                    <td>
                        <input type="password" id="conpass" name="conpass" placeholder="Confirm Your Password" size="36">
                        <br>
                        <p id="conpassError"><?php echo $conpassErr; ?></p>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>
        <br>

        <input type="checkbox" id="tc" name="tc" value="yes">
        <label>I Agree to the Terms and Condition</label>

        <br>
        <p id="tcError"><?php echo $tcErr; ?></p>

        <br>
        <br>

        <p id="message"><?php echo $message; ?></p>

        <input type="submit" value="Create Account" id="b1">
        <input type="button" value="Cancel" id="b2">

        <br>
        <br>

        <label>APPLICATION WILL BE APPROVED BY AN ADMINISTRATOR</label>
    </form>

    <script src="../js/owner%20registration.js"></script>
</body>

</html>