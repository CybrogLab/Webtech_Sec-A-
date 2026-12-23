<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Claims | Findora Finder</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="dashboard.php">FINDORA</a>
        <nav class="nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="my-found-items.php">My Items</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <h1>Claims for your found items</h1>
        <p class="muted">Compare the Owner's lost-item description and proof details with the original Finder
            description before making a decision.</p><?php if($flash):?><div class="alert alert-<?=findora_h($flash['type'])?>"><?=findora_h($flash['message'])?>
        </div><?php endif;?><?php foreach($claims as $c):?><section class="card">
            <h2><?=findora_h($c['claim_code'])?> — <?=findora_h($c['found_name'])?></h2>
            <p>
                <span class="status"><?=findora_h($c['status'])?></span> · Reference <?=findora_h($c['found_code'])?>
            </p>
            <div class="grid">
                <div>
                    <h3>Owner report</h3>
                    <b><?=findora_h($c['owner_name'])?></b>
                    <p><?=findora_h($c['lost_name']??'No linked lost report')?></p>
                    <p><?=findora_h($c['lost_description']??'')?></p>
                    <small>Category: <?=findora_h($c['lost_category']??'')?> · Location: <?=findora_h($c['lost_location']??'')?></small>
                </div>
                <div>
                    <h3>Finder report</h3>
                    <b><?=findora_h($c['found_name'])?></b>
                    <p><?=findora_h($c['found_description'])?></p>
                    <small>Category: <?=findora_h($c['found_category'])?> · Location: <?=findora_h($c['found_location'])?></small>
                </div>
            </div>
            <p>
                <b>Owner's additional identifying details:</b> <?=findora_h($c['additional_info'])?>
            </p>
            <p>
                <b>Current custody:</b> <?=findora_h($c['item_location'])?><?php if(!empty($c['storage_location'])):?> · Storage: <?=findora_h($c['storage_location'])?><?php endif;?>
            </p><?php if(!empty($c['received_by_name'])):?><p>
                <b>Received by Officer:</b> <?=findora_h($c['received_by_name'])?> (<?=findora_h($c['received_at'])?>)
            </p><?php endif;?><?php if(!empty($c['intake_notes'])):?><p>
                <b>Officer intake notes:</b> <?=findora_h($c['intake_notes'])?>
            </p><?php endif;?><p>
                <b>Automated comparison hint:</b> <?=number_format((float)$c['match_score'],1)?>% (informational only; compare the actual evidence
                yourself).
            </p><?php if(!empty($c['found_image'])):?><p>
                <a href="../uploads/<?=rawurlencode(basename($c['found_image']))?>" target="_blank" rel="noopener">View Finder item photo</a>
            </p><?php endif;?><?php if(!empty($c['lost_image'])):?><p>
                <a href="../../owner/uploads/<?=rawurlencode(basename($c['lost_image']))?>" target="_blank"
                    rel="noopener">View Owner lost-item photo</a>
            </p><?php endif;?><p>
                <a href="<?=findora_base_url()?>/document.php?claim=<?=urlencode($c['claim_code'])?>" target="_blank">View submitted proof</a>
            </p><?php if(in_array($c['status'],['Pending','Under Review'],true)):?><form method="post" action="review_claim.php"><?php tokenField(); ?>
                <input type="hidden" name="claim_code" value="<?=findora_h($c['claim_code'])?>">
                <label>Decision</label>
                <select name="decision">
                    <option value="Approved">Approve claim</option>
                    <option value="Rejected">Reject claim</option>
                    <option value="Under Review">Keep under review</option>
                </select>
                <label>Review notes (required)</label>
                <textarea name="notes" minlength="5" required></textarea>
                <button>Save decision</button>
            </form><?php elseif($c['status']==='Approved' && $c['item_location']==='With Finder'):?><p class="success">Approved. The item is still in your custody, so you can record
                the physical handover.</p>
            <form method="post" action="handover.php"><?php tokenField(); ?>
                <input type="hidden" name="claim_code" value="<?=findora_h($c['claim_code'])?>">
                <label>Handover location</label>
                <input name="location" required>
                <label>Handover date</label>
                <input type="date" name="date" max="<?=date('Y-m-d')?>" value="<?=date('Y-m-d')?>" required>
                <label>Handover notes</label>
                <textarea name="notes" minlength="5" required></textarea>
                <button onclick="return confirm('Confirm the item has physically been handed to the Owner?')">
                    Complete handover</button>
            </form><?php elseif($c['status']==='Approved' && $c['item_location']==='Handed to Officer'):?><p class="muted">This item has been received by the Local Officer. The Officer must
                complete the physical handover.</p><?php endif;?>
        </section><?php endforeach;if(!$claims):?><section class="card">No current claims have been submitted for your items.
        </section><?php endif;?><script src="../../common/view/assets/form-validation.js"></script>
    </main>
</body>
</html>
