<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>My Found Items | Findora</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="dashboard.php">FINDORA</a>
        <nav class="nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="report-found.php">Report Found</a>
            <a href="lost-reports.php">Owner Lost Reports</a>
            <a href="claim-requests.php">Claims</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <section class="card">
            <h1>My found items</h1><?php if($flash):?><div class="alert alert-<?=findora_h($flash['type'])?>"><?=findora_h($flash['message'])?></div><?php endif;?>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Reference</th>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Current custody</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr><?php foreach($rows as $r):?><tr>
                        <td><?=findora_h($r['item_code'])?></td>
                        <td><?=findora_h($r['item_name'])?></td>
                        <td><?=findora_h($r['category'])?></td>
                        <td><?=findora_h($r['location'])?></td>
                        <td><?=findora_h($r['item_location'])?><?php if($r['storage_location']):?>
                            <br>
                            <small><?=findora_h($r['storage_location'])?></small><?php endif;?>
                        </td>
                        <td>
                            <span class="status"><?=findora_h($r['status'])?></span>
                        </td>
                        <td><?php if((int)$r['claim_count']===0 && $r['item_location']==='With Finder' && in_array($r['status'],['Active','On Hold'])):?><form method="post" action="finder_actions.php"><?php tokenField(); ?>
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="item_code" value="<?=findora_h($r['item_code'])?>">
                                <select name="status">
                                    <option value="Active" <?=$r['status']==='Active'?'selected':''?>>Active</option>
                                    <option value="On Hold" <?=$r['status']==='On Hold'?'selected':''?>>On Hold</option>
                                    <option value="Needs Correction" <?=$r['status']==='Needs Correction'?'selected':''?>>Needs Correction</option>
                                </select>
                                <button>Update</button>
                            </form>
                            <form method="post" action="finder_actions.php"
                                onsubmit="return confirm('Delete this found-item report?')"><?php tokenField(); ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="item_code" value="<?=findora_h($r['item_code'])?>">
                                <button class="secondary">Delete</button>
                            </form><?php else:?><small>Claim linked / handover in progress — changes locked.
                            </small><?php endif;?>
                        </td>
                    </tr><?php endforeach;if(!$rows):?><tr>
                        <td colspan="7">No current found items. Completed handovers are removed from this list.
                        </td>
                    </tr><?php endif;?>
                </table>
            </div>
            <p>
                <a class="btn" href="report-found.php">Report another found item</a>
            </p>
        </section>
    </main>
    <script src="../../common/view/assets/form-validation.js"></script>
</body>
</html>
