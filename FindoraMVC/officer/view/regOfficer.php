<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>OFFICER REGISTRATION FORM</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
    <script src="../view/regOfficer.js" defer></script>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="../../index.php">FINDORA</a>
        <nav class="nav">
            <a href="../../index.php">Home</a>
            <a href="../../login.php">Login</a>
        </nav>
    </header>
    <main class="container">
        <section class="card">
            <h1>OFFICER REGISTRATION</h1>
            <p>Lost & Found Management System</p>
            <br>
            <form method="post" action="" enctype="multipart/form-data" onsubmit="return validateRegistration()"
                novalidate><?php tokenField(); ?> <fieldset>
                    <legend>Personal information</legend>
                    <table>
                        <tr>
                            <td>
                                <label for="fullname">Full Name:</label>
                            </td>
                            <td>
                                <input type="text" id="fullname" name="fullname" size="36" required minlength="2"
                                    maxlength="100">
                                <p id="fullnameErr" style="color:red;"> <?php echo $fullnameErr; ?> </p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="email">Email:</label>
                            </td>
                            <td>
                                <input type="email" id="email" name="email" size="36" required maxlength="150">
                                <p id="emailErr" style="color:red;"> <?php echo $emailErr; ?> </p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="number">Phone Number:</label>
                            </td>
                            <td>
                                <input type="tel" id="number" name="number" size="28" required minlength="11"
                                    maxlength="11">
                                <p id="numberErr" style="color:red;"> <?php echo $numberErr; ?> </p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="employeeid">Employee ID:</label>
                            </td>
                            <td>
                                <input type="text" id="employeeid" name="employeeid" required minlength="2"
                                    maxlength="60">
                                <p id="employeeidErr" style="color:red;"> <?php echo $employeeidErr; ?> </p>
                            </td>
                        </tr>
                    </table>
                </fieldset>
                <br>
                <fieldset>
                    <legend>Organization Details</legend>
                    <table>
                        <tr>
                            <td>
                                <label for="orgname">Organization Name:</label>
                            </td>
                            <td>
                                <input type="text" id="orgname" name="orgname" size="30" required maxlength="150">
                                <p id="orgnameErr" style="color:red;"> <?php echo $orgnameErr; ?> </p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="orgtype">Organization Type:</label>
                            </td>
                            <td>
                                <select name="orgtype" id="orgtype" required>
                                    <option value="">Select Organization Type</option>
                                    <option value="school"> SCHOOL </option>
                                    <option value="college"> COLLEGE </option>
                                    <option value="university"> UNIVERSITY </option>
                                </select>
                                <p id="orgtypeErr" style="color:red;"> <?php echo $orgtypeErr; ?> </p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="designation">Department / Designation:</label>
                            </td>
                            <td>
                                <input type="text" id="designation" name="designation" required maxlength="100">
                                <p id="designationErr" style="color:red;"> <?php echo $designationErr; ?> </p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="orgaddress">Organization Address:</label>
                            </td>
                            <td>
                                <textarea name="orgaddress" id="orgaddress" rows="5" cols="30" required
                                    maxlength="1000"></textarea>
                                <p id="orgaddressErr" style="color:red;"> <?php echo $orgaddressErr; ?> </p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="document">Authorization Document:</label>
                            </td>
                            <td>
                                <input type="file" id="document" name="document" data-max-bytes="5242880"
                                    accept=".pdf,.jpg,.jpeg,.png" required>
                                <p id="documentErr" style="color:red;"> <?php echo $documentErr; ?> </p>
                            </td>
                        </tr>
                    </table>
                </fieldset>
                <br>
                <fieldset>
                    <legend>Security</legend>
                    <table>
                        <tr>
                            <td>
                                <label for="pass">Password:</label>
                            </td>
                            <td>
                                <input type="password" id="pass" name="pass" size="20" required minlength="8"
                                    maxlength="72">
                                <p id="passErr" style="color:red;"> <?php echo $passErr; ?> </p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="cpass">Confirm Password:</label>
                            </td>
                            <td>
                                <input type="password" id="cpass" name="cpass" size="20" required minlength="8"
                                    maxlength="72">
                                <p id="cpassErr" style="color:red;"> <?php echo $cpassErr; ?> </p>
                            </td>
                        </tr>
                    </table>
                </fieldset>
                <br>
                <input type="checkbox" id="rd" name="rd" required>
                <label for="rd">I agree to the terms and conditions</label>
                <p id="rdErr" style="color:red;"> <?php echo $rdErr; ?> </p>
                <br>
                <input type="submit" value="Submit Application">
                <br>
                <br>
                <label>APPLICATION WILL BE APPROVED BY AN ADMINISTRATOR</label>
                <p id="serverMessage" style="color:<?php echo $messageColor; ?>;font-weight:bold;"><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
            </form>
        </section>
    </main>
    <script src="../../common/view/assets/form-validation.js"></script>
</body>
</html>
