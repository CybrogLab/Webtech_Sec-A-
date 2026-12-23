<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Submit Claim | Findora</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="owner%20dashboard.php">FINDORA</a>
        <nav class="nav">
            <a href="owner%20dashboard.php">Dashboard</a>
            <a href="report%20lost.php">Report Lost</a>
            <a href="lost%20item.php">My Lost Items</a>
            <a href="matches.php">Matches</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <section class="card">
            <h1>Submit an ownership claim</h1>
            <p class="muted">Select one of your lost reports and the matching found item. The claim will appear as
                Pending until the reporting Finder or a Local Officer reviews it.</p><?php if($message):?><div
                class="alert alert-error"><?=findora_h($message)?></div><?php endif;?><form method="post"
                enctype="multipart/form-data" id="claimForm" novalidate><?php tokenField(); ?><label>Your lost-item report
                </label>
                <select name="lost_item_id" required>
                    <option value="">Select your lost report</option><?php foreach($lostRows as $l):?><option value="<?=(int)$l['id']?>"
                        <?=(int)$lostId===(int)$l['id']?'selected':''?>><?=findora_h($l['item_code'].' — '.$l['item_name'].' ('.$l['status'].')')?></option><?php endforeach;?>
                </select>
                <p class="error"><?=findora_h($lostIdErr)?></p>
                <label>Found item</label>
                <select name="itemid" required>
                    <option value="">Select a currently available found item</option><?php foreach($foundRows as $f):?><option
                        value="<?=findora_h($f['item_code'])?>" <?=($itemid===$f['item_code']||($selectedFound??'')===$f['item_code'])?'selected':''?>><?=findora_h($f['item_code'].' — '.$f['item_name'].' / '.$f['category'].' / '.$f['location'])?></option><?php endforeach;?>
                </select>
                <p class="error"><?=findora_h($itemidErr)?></p>
                <label>Proof of ownership (JPG, PNG or PDF; max 5 MB)</label>
                <input type="file" name="proof" accept="image/jpeg,image/png,application/pdf" required>
                <p class="error"><?=findora_h($proofErr)?></p>
                <label>Additional identifying details</label>
                <textarea name="information" minlength="10" maxlength="2000" required><?=findora_h($information)?></textarea>
                <p class="error"><?=findora_h($informationErr)?></p>
                <button type="submit" <?=(!$lostRows||!$foundRows)?'disabled':''?>>Submit claim</button>
            </form><?php if(!$lostRows):?><p class="alert">Report a lost item before submitting a claim.</p><?php endif;?>
        </section>
    </main>
    <script src="../../common/view/assets/form-validation.js"></script>
</body>
</html>
