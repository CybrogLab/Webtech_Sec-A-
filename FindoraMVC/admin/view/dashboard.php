<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html lang="en" data-theme="<?=findora_h($appearance['theme'])?>" data-accent="<?=findora_h($appearance['accent'])?>" data-density="<?=findora_h($appearance['density'])?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Moderator Dashboard | Findora</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
    <link rel="stylesheet" href="../view/style.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="dashboard.php">FINDORA / MODERATOR</a>
        <nav class="nav">
            <span><?=findora_h($user['name'])?></span>
            <a href="settings.php">Settings</a>
            <a href="database.php">Database</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="admin-wrap">
        <h1>Platform overview</h1>
        <p class="muted">All figures below are read live from the database. No sample users or listings are
            included.</p><?php if($flash):?><div class="alert"><?=findora_h($flash['message'])?></div><?php endif;?><section class="grid">
            <div class="stat">Registered accounts<strong><?=$stats['users']?></strong>
            </div>
            <div class="stat">Owners<strong><?=$stats['owners']?></strong>
            </div>
            <div class="stat">Finders<strong><?=$stats['finders']?></strong>
            </div>
            <div class="stat">Approved Officers<strong><?=$stats['officers']?></strong>
            </div>
            <div class="stat">Lost reports<strong><?=$stats['lost']?></strong>
            </div>
            <div class="stat">Active found items<strong><?=$stats['found']?></strong>
            </div>
            <div class="stat">Pending claims<strong><?=$stats['pending_claims']?></strong>
            </div>
            <div class="stat">Completed handovers<strong><?=$stats['history']?></strong>
            </div>
            <div class="stat">User reports<strong><?=$stats['reports']?></strong>
            </div>
        </section>
        <nav class="admin-links">
            <a href="database.php#users">Manage Users</a>
            <a href="database.php#items">Listings</a>
            <a href="database.php#claims">Claims</a>
            <a href="database.php#reports">Reports</a>
            <a href="database.php#applications">Officer Applications</a>
            <a href="database.php#history">Handover History</a>
            <a href="database.php#categories">Categories</a>
            <a href="database.php#logs">Activity Logs</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
        <section class="card">
            <h2>Live database workbench</h2>
            <p>Use the workbench for user status, categories, listings, officer applications and audit records.</p>
            <a class="btn" href="database.php">Open database workbench</a>
        </section>
    </main>
</body>
</html>
