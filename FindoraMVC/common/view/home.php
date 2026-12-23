<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Findora | Lost & Found</title>
    <link rel="stylesheet" href="common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="index.php">FINDORA</a>
        <nav class="nav"><?php if($user):?><span class="muted">Signed in as <?=findora_h($user['name'])?> (<?=findora_h($user['role'])?>)</span>
            <a href="dashboard.php">Open Dashboard</a>
            <a href="logout.php">Logout</a><?php else:?><a href="login.php?role=all">Login</a>
            <a class="btn" href="signup.php">Sign Up</a><?php endif;?>
        </nav>
    </header>
    <main class="container">
        <section class="hero">
            <h1>Lost something? Found something?</h1>
            <p>Findora connects people who have lost belongings with people who have found them. Report items,
                submit ownership claims, verify details and arrange secure handovers.</p>
            <div class="actions">
                <?php if($user): ?>
                <a class="btn" href="dashboard.php">Open dashboard</a>
                <?php else: ?>
                <a class="btn" href="signup.php">Create an account</a>
                <a class="btn secondary" href="login.php?role=all">Login</a>
                <a href="officer/control/regOfficer.php">Apply as Local Officer</a>
                <?php endif; ?>
            </div>
        </section>
        <?php if(!$user): ?>
        <section class="grid">
            <article class="card">
                <h2>Owner</h2>
                <p>Report lost belongings, see current found-item listings, submit claims and track their progress.
                </p>
                <a class="btn" href="signup.php?role=owner">Create Owner account</a>
                <p>
                    <a href="login.php?role=owner">Sign in as owner</a>
                </p>
            </article>
            <article class="card">
                <h2>Finder</h2>
                <p>Report found items, manage your reports, review claims for your items and complete approved
                    handovers.</p>
                <a class="btn" href="signup.php?role=finder">Create Finder account</a>
                <p>
                    <a href="login.php?role=finder">Sign in as finder</a>
                </p>
            </article>
            <article class="card">
                <h2>Local Officer</h2>
                <p>Receive found items at the office, record intake details, compare item descriptions and verify
                    claims.</p>
                <a class="btn" href="officer/control/regOfficer.php">Officer application</a>
                <p>
                    <a href="login.php?role=officer">Sign in as officer</a>
                </p>
            </article>
            <article class="card">
                <h2>Platform Moderator</h2>
                <p>Review actual registered accounts, live listings, claims, officer applications and completed
                    item history.</p>
                <a class="btn" href="login.php?role=moderator">Moderator login</a>
            </article>
        </section>
        <p class="small">Use your registered email to sign in.</p>
    <?php endif; ?>
    </main>
    <footer class="footer">Findora · Lost &amp; Found Service</footer>
</body>
</html>
