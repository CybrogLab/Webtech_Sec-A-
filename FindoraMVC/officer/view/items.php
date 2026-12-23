<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Officer | Items</title>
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
        <h1>Item intake and records</h1>
        <p class="muted">When a Finder brings a physical item to the office, record who received it, where it is
            stored and any intake notes.</p><?php if($message):?><div class="alert"><?=findora_h($message)?></div>
        <?php endif;?><?php if($flash):?><div class="alert"><?=findora_h($flash['message'])?></div><?php endif;?><form method="get" class="inline">
            <input name="search" value="<?=findora_h($search)?>" placeholder="Search item, category or reference">
            <button>Search</button>
        </form>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>Type / Reference</th>
                    <th>Item & description</th>
                    <th>Reported by</th>
                    <th>Location</th>
                    <th>Status / custody</th>
                    <th>Action</th>
                </tr><?php foreach($rows as $r):?><tr>
                    <td><?=findora_h($r['kind'])?>
                        <br><?=findora_h($r['item_code'])?>
                    </td>
                    <td>
                        <b><?=findora_h($r['item_name'])?></b>
                        <br><?=findora_h($r['description'])?>
                        <br>
                        <small><?=findora_h($r['category'])?></small>
                    </td>
                    <td><?=findora_h($r['reporter_name']??'Unknown')?><?php if(!empty($r['reporter_email'])):?>
                        <br>
                        <small><?=findora_h($r['reporter_email'])?></small><?php endif;?>
                    </td>
                    <td><?=findora_h($r['location'])?></td>
                    <td>
                        <span class="status"><?=findora_h($r['status'])?></span>
                        <br><?=findora_h($r['item_location']??'—')?><?php if($r['storage_location']):?>
                        <br>Storage: <?=findora_h($r['storage_location'])?><?php endif;?><?php if($r['received_at']):?>
                        <br>Received: <?=findora_h($r['received_at'])?><?php endif;?><?php if($r['receiver_name']):?>
                        <br>Officer: <?=findora_h($r['receiver_name'])?><?php endif;?><?php if($r['intake_notes']):?>
                        <br>
                        <small><?=findora_h($r['intake_notes'])?></small><?php endif;?>
                    </td>
                    <td><?php if($r['kind']==='Found'&&$r['item_location']==='With Finder'&&in_array($r['status'],['Active','Claim Pending','Approved for Handover'])):?><form method="post"><?php tokenField(); ?>
                            <input type="hidden" name="action" value="receive">
                            <input type="hidden" name="item_code" value="<?=findora_h($r['item_code'])?>">
                            <label>Office storage location</label>
                            <input name="storage_location" maxlength="180" required
                                placeholder="e.g. Officer desk / Locker 2">
                            <label>Information collected from Finder</label>
                            <textarea name="intake_notes" minlength="5" required
                                placeholder="Condition, identifying marks, received from..."></textarea>
                            <button>Receive item</button>
                        </form><?php elseif($r['kind']==='Found'):?><b><?=findora_h($r['item_location'])?></b><?php else:?>Owner report — compare against
                        claims.<?php endif;?><?php if((int)$r['claim_count']===0 && $r['item_location']!=='Handed to Officer'):?><form method="post" class="inline"><?php tokenField(); ?>
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="type" value="<?=strtolower($r['kind'])?>">
                            <input type="hidden" name="item_code" value="<?=findora_h($r['item_code'])?>"><?php if($r['kind']==='Lost'):?><select
                                name="status">
                                <option>Searching</option>
                                <option>On Hold</option>
                                <option>Needs Correction</option>
                            </select><?php else:?><select name="status">
                                <option>Active</option>
                                <option>On Hold</option>
                                <option>Needs Correction</option>
                            </select><?php endif;?><button>Update status</button>
                        </form>
                        <form method="post" onsubmit="return confirm('Remove this report?')"><?php tokenField(); ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="type" value="<?=strtolower($r['kind'])?>">
                            <input type="hidden" name="item_code" value="<?=findora_h($r['item_code'])?>">
                            <button class="secondary">Delete</button>
                        </form><?php else:?><small>Claim history is linked; deletion and manual status changes are
                            locked.</small><?php endif;?>
                    </td>
                </tr><?php endforeach;if(!$rows):?><tr>
                    <td colspan="6">No current item reports.</td>
                </tr><?php endif;?>
            </table>
        </div>
        <script src="../../common/view/assets/form-validation.js"></script>
    </main>
</body>
</html>
