<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Findora | Sign Up</title>
    <link rel="stylesheet" href="common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="index.php">FINDORA</a>
        <nav class="nav">
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
        </nav>
    </header>
    <main class="auth card">
        <h1>Create your account</h1>
        <p class="muted">Choose the role that describes how you use Findora. Moderator accounts are created
            separately; Officer accounts require approval.</p><?php if($error):?><div class="alert alert-error">
            <?=findora_h($error)?></div><?php endif;?> <form method="post" id="signupForm" novalidate><?php tokenField(); ?><label
                for="role">Register as</label>
            <select name="role" id="role" required>
                <option value="">Select role</option>
                <option value="owner" <?=($form['role']??$selectedRole)==='owner'?'selected':''?>>Owner — report lost belongings and submit claims</option>
                <option value="finder" <?=($form['role']??$selectedRole)==='finder'?'selected':''?>>Finder — report found belongings and review claims</option>
            </select>
            <label for="name">Full name</label>
            <input id="name" name="name" minlength="2" required maxlength="100" value="<?=findora_h($form['name']??'')?>">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="150" required value="<?=findora_h($form['email']??'')?>">
            <label for="phone">Phone</label>
            <input id="phone" name="phone" value="<?=findora_h($form['phone']??'')?>">
            <div id="ownerFields">
                <label for="country">Country</label>
                <input id="country" name="country" maxlength="60" value="<?=findora_h($form['country']??'Bangladesh')?>">
                <label for="city">City</label>
                <input id="city" name="city" maxlength="80" value="<?=findora_h($form['city']??'')?>">
            </div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required minlength="8">
            <label for="confirm_password">Confirm password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            <p>
                <button type="submit">Create account</button>
                <a class="btn secondary" href="login.php">Cancel</a>
            </p>
        </form>
        <p class="small">Are you a Local Officer? <a href="officer/control/regOfficer.php">Submit an
                officer application</a>. After approval, you can log in here.</p>
    </main>
    <script src="common/view/assets/signup.js"></script>
    <script src="common/view/assets/form-validation.js"></script>
</body>
</html>
