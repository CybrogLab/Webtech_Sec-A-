<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Findora | Login</title>
    <link rel="stylesheet" href="common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="index.php">FINDORA</a>
        <nav class="nav">
            <a href="index.php">Home</a>
            <a href="signup.php">Create account</a>
            <a href="officer/control/regOfficer.php">Officer application</a>
        </nav>
    </header>
    <main class="auth card">
        <h1><?=findora_h($roles[$selected]??'Findora')?> login</h1>
        <p class="muted">
            <a href="login.php?role=all">Any account</a> <?php foreach($roles as $key=>$title): ?> · <a href="?role=<?=$key?>"><?=$title?>
            </a><?php endforeach; ?>
        </p><?php if($flash):?><div class="alert alert-success"><?=findora_h($flash['message'])?></div><?php endif;?><?php if($error):?><div
            class="alert alert-error"><?=findora_h($error)?></div><?php endif;?> <form method="post" novalidate
            id="loginForm"><?php tokenField(); ?><label for="email">Email address</label>
            <input type="email" id="email" name="email" required value="<?=findora_h($form['email']??'')?>">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <p>
                <button type="submit">Login</button>
            </p>
        </form>
        <p class="small">New to Findora? <a href="signup.php">Create an Owner or Finder account</a>.</p>
        <p class="small">Officer accounts need moderator approval.</p>
    </main>
    <script src="common/view/assets/form-validation.js"></script>
</body>
</html>
