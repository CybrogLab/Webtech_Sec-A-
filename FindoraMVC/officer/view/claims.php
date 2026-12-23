<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Officer | Claim Verification</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="items.php">FINDORA / OFFICER</a>
        <nav class="nav">
            <a href="items.php">Items & Intake</a>
            <a href="claims.php">Claims & Handovers</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <h1>Claim verification and handover</h1>
        <p class="muted">Compare the Owner's reported lost-item details with the original Finder report and claim
            evidence. The comparison percentage is only a guide; approval remains a human decision.</p><?php if($message):?>
        <div class="alert"><?=findora_h($message)?></div><?php endif;?><?php foreach($claims as $c):?><section class="card">
            <h2><?=findora_h($c['claim_code'])?> — <?=findora_h($c['found_name'])?></h2>
            <p>
                <span class="status"><?=findora_h($c['status'])?></span> · <?=findora_h($c['found_code'])?> · <?=number_format((float)$c['match_score'],1)?>% text similarity hint
            </p>
            <div class="grid">
                <div>
                    <h3>Owner's report</h3>
                    <b><?=findora_h($c['owner_name'])?></b>
                    <p><?=findora_h($c['lost_name']??'No linked lost report')?></p>
                    <p><?=findora_h($c['lost_description']??'')?></p>
                    <p class="small">Category: <?=findora_h($c['lost_category']??'')?> · Lost location: <?=findora_h($c['lost_location']??'')?></p>
                </div>
                <div>
                    <h3>Finder's report</h3>
                    <b><?=findora_h($c['found_name'])?></b>
                    <p><?=findora_h($c['found_description'])?></p>
                    <p class="small">Category: <?=findora_h($c['found_category'])?> · Found location: <?=findora_h($c['found_location'])?></p>
                </div>
            </div>
            <p>
                <b>Claim information:</b> <?=findora_h($c['additional_info'])?>
            </p>
            <p>
                <b>Current custody:</b> <?=findora_h($c['item_location'])?><?php if(!empty($c['storage_location'])):?> · Storage: <?=findora_h($c['storage_location'])?><?php endif;?>
            </p><?php if(!empty($c['received_by_name'])):?><p>
                <b>Received by:</b> <?=findora_h($c['received_by_name'])?> (<?=findora_h($c['received_at'])?>)
            </p><?php endif;?><?php if(!empty($c['intake_notes'])):?><p>
                <b>Officer intake notes:</b> <?=findora_h($c['intake_notes'])?>
            </p><?php endif;?><?php if(!empty($c['found_image'])):?><p>
                <a href="../../finder/uploads/<?=rawurlencode(basename($c['found_image']))?>" target="_blank" rel="noopener">View
                    Finder item photo</a>
            </p><?php endif;?><?php if(!empty($c['lost_image'])):?><p>
                <a href="../../owner/uploads/<?=rawurlencode(basename($c['lost_image']))?>" target="_blank"
                    rel="noopener">View Owner lost-item photo</a>
            </p><?php endif;?><p>
                <b>Proof:</b>
                <a href="<?=findora_base_url()?>/document.php?claim=<?=urlencode($c['claim_code'])?>" target="_blank">Open proof document</a>
            </p><?php if(in_array($c['status'],['Pending','Under Review'],true)):?><form method="post"><?php tokenField(); ?>
                <input type="hidden" name="action" value="review">
                <input type="hidden" name="claim_code" value="<?=findora_h($c['claim_code'])?>">
                <label>Decision</label>
                <select name="decision">
                    <option value="Approved">Approve — descriptions/evidence match</option>
                    <option value="Rejected">Reject — details do not match</option>
                    <option value="Under Review">Need more verification</option>
                </select>
                <label>Review notes</label>
                <textarea name="notes" minlength="5" required
                    placeholder="Explain which details matched or did not match"></textarea>
                <button>Save claim decision</button>
            </form><?php elseif($c['status']==='Approved' && $c['item_location']==='Handed to Officer'):?><p class="success">Approved. The item is in Office custody, so you can record the
                physical handover.</p>
            <form method="post"><?php tokenField(); ?>
                <input type="hidden" name="action" value="handover">
                <input type="hidden" name="claim_code" value="<?=findora_h($c['claim_code'])?>">
                <label>Handover location</label>
                <input name="location" required>
                <label>Handover date</label>
                <input type="date" name="handover_date" max="<?=date('Y-m-d')?>" value="<?=date('Y-m-d')?>" required>
                <label>Handover notes / receiver confirmation</label>
                <textarea name="notes" minlength="5" required></textarea>
                <button onclick="return confirm('Confirm that the item was physically handed to the Owner?')">
                    Complete handover</button>
            </form><?php elseif($c['status']==='Approved' && $c['item_location']==='With Finder'):?><p class="muted">This item is still with the reporting Finder. The Finder must
                complete the physical handover.</p><?php endif;?>
        </section><?php endforeach;if(!$claims):?><section class="card">There are no current claims for review.</section><?php endif;?>
        <script src="../../common/view/assets/form-validation.js"></script>
    </main>
</body>
</html>
