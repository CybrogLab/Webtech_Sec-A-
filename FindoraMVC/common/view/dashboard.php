<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Findora</title>
    <link rel="stylesheet" href="common/view/assets/findora.css">
    <script defer src="common/view/assets/dashboard.js"></script>
    <script defer src="common/view/assets/form-validation.js"></script>
</head>
<body data-endpoint="<?=$folder?>/control/ajax.php">
    <header class="topbar">
        <a class="brand" href="index.php">FINDORA</a>
        <nav class="nav">
            <a href="index.php">Home</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main class="container <?= $compact?'compact':'' ?>">
        <p class="muted"><?= ucfirst($role) ?> / Overview</p>
        <h1>Welcome, <?=findora_h($user['name'])?></h1>
        <div class="actions"> <?php foreach ($links[$role] as $label=>$url): ?> <a class="btn" href="<?=$url?>"><?=$label?></a> <?php endforeach; ?> </div>
        <?php if ($flash): ?><p role="status"><?=findora_h($flash['message'])?></p><?php endif; ?> <section class="card">
            <div class="actions">
                <h2>Activity</h2>
                <button id="refresh">Refresh counts</button>
                <form method="post"><?php tokenField(); ?><button name="layout" value="<?=$compact?'normal':'compact'?>"><?=$compact?'Normal':'Compact'?> view
                    </button>
                </form>
            </div>
            <div class="grid"> <?php foreach ($counts as $key=>$value): ?> <div class="stat"><?=ucfirst($key)?><strong id="count-<?=str_replace(' ', '-', $key)?>">
                        <?=(int)$value?></strong>
                </div> <?php endforeach; ?> </div>
            <p id="notice" role="status"></p>
        </section>
        <section class="card">
            <h2><?=$labels[$role]?></h2>
            <form id="lookup">
                <label for="term">Search by name or code. Leave blank for up to ten results.</label>
                <input id="term" maxlength="80">
                <button>Search</button>
            </form>
            <ul id="results" aria-live="polite"></ul>
        </section> <?php if ($role!=='moderator'): ?> <details class="card">
            <summary>Report a suspicious listing</summary>
            <form method="post"><?php tokenField(); ?> <label>Listing code
                    <input name="code" required placeholder="FND-0001 or LST-0001">
                </label>
                <label>What happened?
                    <textarea name="reason" required minlength="10" maxlength="500"></textarea>
                </label>
                <button>Send to moderator</button>
            </form>
        </details> <?php endif; ?>
    </main>
</body>
</html>
