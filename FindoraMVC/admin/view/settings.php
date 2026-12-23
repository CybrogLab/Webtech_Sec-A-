<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html lang="en" data-theme="<?=findora_h($values['theme'])?>" data-accent="<?=findora_h($values['accent'])?>" data-density="<?=findora_h($values['density'])?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Moderator Settings | Findora</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
    <link rel="stylesheet" href="../view/style.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="dashboard.php">FINDORA / MODERATOR</a>
        <nav class="nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="database.php">Database</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <section class="card">
            <h1>Settings and appearance</h1>
            <p class="muted">Preferences are stored in the shared MySQL settings table for this Moderator account.
            </p><?php if($message):?><div class="alert"><?=findora_h($message)?></div><?php endif;?><form method="post"><?php tokenField(); ?>
                <label>Theme</label>
                <select name="theme">
                    <option value="dark" <?=$values['theme']==='dark'?'selected':''?>>Dark</option>
                    <option value="light" <?=$values['theme']==='light'?'selected':''?>>Light</option>
                </select>
                <label>Accent colour</label>
                <select name="accent">
                    <option value="red" <?=$values['accent']==='red'?'selected':''?>>Red</option>
                    <option value="orange" <?=$values['accent']==='orange'?'selected':''?>>Orange</option>
                    <option value="teal" <?=$values['accent']==='teal'?'selected':''?>>Teal</option>
                </select>
                <label>Layout density</label>
                <select name="density">
                    <option value="comfortable" <?=$values['density']==='comfortable'?'selected':''?>>Comfortable</option>
                    <option value="compact" <?=$values['density']==='compact'?'selected':''?>>Compact</option>
                </select>
                <p>
                    <button>Save preferences</button>
                    <a class="btn secondary" href="database.php">Return to workbench</a>
                </p>
            </form>
        </section>
        <script src="../../common/view/assets/form-validation.js"></script>
    </main>
</body>
</html>
