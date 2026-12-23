<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>First Moderator Setup</title>
    <link rel="stylesheet" href="common/view/assets/findora.css">
</head>
<body>
    <main class="auth card">
        <h1>Initial Moderator Setup</h1>
        <p class="muted">This page works only until the first Moderator account is created.</p><?php if($error):?><div
            class="alert alert-error"><?=findora_h($error)?></div><?php endif;?><form method="post"><?php tokenField(); ?><label>
                Moderator name</label>
            <input name="name" required minlength="2" maxlength="100">
            <label>Moderator email</label>
            <input type="email" name="email" required>
            <label>Password (at least 12 characters)</label>
            <input type="password" name="password" minlength="12" required>
            <label>Confirm password</label>
            <input type="password" name="confirm_password" required>
            <p>
                <button>Create secure Moderator account</button>
            </p>
        </form>
    </main>
    <script src="common/view/assets/form-validation.js"></script>
</body>
</html>
