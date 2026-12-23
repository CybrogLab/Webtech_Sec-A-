<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Owner Dashboard | Findora</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="../../index.php">FINDORA</a>
        <nav class="nav">
            <a href="owner%20dashboard.php">Dashboard</a>
            <a href="report%20lost.php">Report Lost</a>
            <a href="lost%20item.php">My Lost Items</a>
            <a href="matches.php">Matches</a>
            <a href="submit%20claim.php">Submit Claim</a>
            <a href="update%20profile.php">Profile</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <h1>Welcome, <?=findora_h($user['name'])?></h1>
        <p class="muted">This dashboard shows your current reports and claim statuses from the shared database.</p>
        <?php if($flash):?><div class="alert alert-<?=findora_h($flash['type'])?>"><?=findora_h($flash['message'])?></div><?php endif;?><section class="grid">
            <div class="stat">Lost items reported<strong><?=$lostCount?></strong>
            </div>
            <div class="stat">Claims submitted<strong><?=$claimCount?></strong>
            </div>
            <div class="stat">Pending claims<strong><?=$pendingCount?></strong>
            </div>
        </section>
        <section class="card">
            <h2>Recent lost-item reports</h2>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Item</th>
                        <th>Date Lost</th>
                        <th>Status</th>
                    </tr><?php foreach($recentItems as $r):?><tr>
                        <td><?=findora_h($r['item_name'])?></td>
                        <td><?=findora_h($r['date_lost'])?></td>
                        <td>
                            <span class="status"><?=findora_h($r['status'])?></span>
                        </td>
                    </tr><?php endforeach;if(!$recentItems):?><tr>
                        <td colspan="3">No lost-item reports yet.</td>
                    </tr><?php endif;?>
                </table>
            </div>
        </section>
        <section class="card">
            <h2>Your claims</h2>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Claim ID</th>
                        <th>Found Item</th>
                        <th>Status</th>
                        <th>Submitted</th>
                    </tr><?php foreach($recentClaims as $r):?><tr>
                        <td><?=findora_h($r['claim_code'])?></td>
                        <td><?=findora_h($r['item_name']??$r['found_item_id'])?> (<?=findora_h($r['found_item_id'])?>)</td>
                        <td>
                            <span class="status <?=strtolower($r['status'])?>"><?=findora_h($r['status'])?></span>
                        </td>
                        <td><?=findora_h($r['created_at'])?></td>
                    </tr><?php endforeach;if(!$recentClaims):?><tr>
                        <td colspan="4">No claims submitted yet.</td>
                    </tr><?php endif;?>
                </table>
            </div>
            <p>
                <a class="btn" href="matches.php">Find matching items</a>
            </p>
        </section>
    </main>
</body>
</html>
