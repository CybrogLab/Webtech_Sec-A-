<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Finder Dashboard | Findora</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="dashboard.php">FINDORA</a>
        <nav class="nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="report-found.php">Report Found</a>
            <a href="lost-reports.php">Owner Lost Reports</a>
            <a href="my-found-items.php">My Found Items</a>
            <a href="claim-requests.php">Claims</a>
            <a href="profile-page.php">Profile</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <h1>Welcome, <?=findora_h($user['name'])?></h1>
        <p class="muted">Your found-item reports and claims are loaded from the live Findora database.</p>
        <?php if($flash):?><div class="alert alert-<?=findora_h($flash['type'])?>"><?=findora_h($flash['message'])?></div><?php endif;?><section class="grid">
            <div class="stat">Returned items<strong><?=$summary['returned']?></strong></div>
            <div class="stat">Items reported<strong><?=$total?></strong>
            </div>
            <div class="stat">Current active items<strong><?=$active?></strong>
            </div>
            <div class="stat">Pending claims<strong><?=$pending?></strong>
            </div>
        </section>
        <section class="card">
            <h2>Recent found items</h2>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Reference</th>
                        <th>Item</th>
                        <th>Found date</th>
                        <th>Location</th>
                        <th>Status</th>
                    </tr><?php foreach($items as $i):?><tr>
                        <td><?=findora_h($i['item_code'])?></td>
                        <td><?=findora_h($i['item_name'])?></td>
                        <td><?=findora_h($i['date_found'])?></td>
                        <td><?=findora_h($i['location'])?></td>
                        <td>
                            <span class="status"><?=findora_h($i['status'])?></span>
                        </td>
                    </tr><?php endforeach;if(!$items):?><tr>
                        <td colspan="5">No current reports.</td>
                    </tr><?php endif;?>
                </table>
            </div>
            <p>
                <a class="btn" href="report-found.php">Report a found item</a>
                <a class="btn secondary" href="claim-requests.php">Review claims</a>
            </p>
        </section>
    </main>
</body>
</html>
