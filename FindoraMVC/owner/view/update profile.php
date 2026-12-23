<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Update Profile | Findora</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="owner%20dashboard.php">FINDORA</a>
        <nav class="nav">
            <a href="owner%20dashboard.php">Dashboard</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <section class="card">
            <h1>Update profile</h1><?php if($message):?><div class="alert"><?=findora_h($message)?></div><?php endif;?><form method="post"
                enctype="multipart/form-data"><?php tokenField(); ?><label>Full name</label>
                <input name="fname" required value="<?=findora_h($fname)?>">
                <p class="error"><?=findora_h($fnameErr)?></p>
                <label>Email</label>
                <input type="email" name="email" required value="<?=findora_h($email)?>">
                <p class="error"><?=findora_h($emailErr)?></p>
                <label>Phone</label>
                <input name="phone" required value="<?=findora_h($pn)?>">
                <p class="error"><?=findora_h($pnErr)?></p>
                <label>Country</label>
                <input name="country" maxlength="60" required value="<?=findora_h($country)?>">
                <label>City</label>
                <input name="city" maxlength="80" required value="<?=findora_h($city)?>">
                <label>Profile picture (optional)</label>
                <input type="file" name="profile_picture" accept="image/jpeg,image/png">
                <label>New password (leave blank to keep current)</label>
                <input type="password" name="password" minlength="8">
                <label>Confirm new password</label>
                <input type="password" name="confirm_password">
                <p class="error"><?=findora_h($countryErr.' '.$cityErr.' '.$ppErr.' '.$passErr.' '.$conpassErr)?></p>
                <p class="muted">If changing your password, use at least 8 characters with letters and numbers.</p>
                <button>Save profile</button>
            </form>
        </section>
        <script src="../../common/view/assets/form-validation.js"></script>
    </main>
</body>
</html>
