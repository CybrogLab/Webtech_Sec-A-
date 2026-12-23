<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Finder Profile</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="dashboard.php">FINDORA</a>
        <nav class="nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <section class="card">
            <h1>My Profile</h1><?php if($flash):?><div class="alert"><?=findora_h($flash['message'])?></div><?php endif;?><form method="post"
                action="profile.php"><?php tokenField(); ?><label>Name</label>
                <input name="fullname" required value="<?=findora_h($p['full_name'])?>">
                <label>Email</label>
                <input type="email" name="email" required value="<?=findora_h($p['email'])?>">
                <label>Phone</label>
                <input name="phone" required value="<?=findora_h($p['phone'])?>">
                <button>Save profile</button>
            </form>
        </section>
        <script src="../../common/view/assets/form-validation.js"></script>
    </main>
</body>
</html>
