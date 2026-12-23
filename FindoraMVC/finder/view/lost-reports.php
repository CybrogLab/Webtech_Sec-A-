<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Owner Lost Reports | Findora</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="dashboard.php">FINDORA</a>
        <nav class="nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="report-found.php">Report Found</a>
            <a href="my-found-items.php">My Items</a>
            <a href="claim-requests.php">Claims</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <section class="card">
            <h1>Current Owner lost-item reports</h1>
            <p class="muted">These are actual reports submitted by Owners. Use them to identify a possible match
                when you find an item.</p>
            <form method="get" class="inline">
                <input name="search" placeholder="Search lost item reports" value="<?=findora_h($search)?>">
                <button>Search</button>
            </form>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Reference</th>
                        <th>Item</th>
                        <th>Description</th>
                        <th>Category</th>
                        <th>Lost location</th>
                        <th>Owner</th>
                        <th>Status</th>
                    </tr><?php foreach($rows as $r):?><tr>
                        <td><?=findora_h($r['item_code'])?></td>
                        <td><?=findora_h($r['item_name'])?></td>
                        <td><?=findora_h($r['description'])?></td>
                        <td><?=findora_h($r['category'])?></td>
                        <td><?=findora_h($r['location'])?></td>
                        <td><?=findora_h($r['owner_name'])?></td>
                        <td><?=findora_h($r['status'])?></td>
                    </tr><?php endforeach;if(!$rows):?><tr>
                        <td colspan="7">No active lost-item reports found.</td>
                    </tr><?php endif;?>
                </table>
            </div>
        </section>
    </main>
    <script src="../../common/view/assets/form-validation.js"></script>
</body>
</html>
