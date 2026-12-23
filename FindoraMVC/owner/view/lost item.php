<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>My Lost Items | Findora</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="owner%20dashboard.php">FINDORA</a>
        <nav class="nav">
            <a href="owner%20dashboard.php">Dashboard</a>
            <a href="report%20lost.php">Report Lost</a>
            <a href="matches.php">Matches</a>
            <a href="submit%20claim.php">Claims</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <section class="card">
            <h1>My lost-item reports</h1><?php if($flash):?><div class="alert alert-success"><?=findora_h($flash['message'])?></div>
            <?php endif;?><?php if($deleteMessage):?><div class="alert"><?=findora_h($deleteMessage)?></div><?php endif;?><form method="get"
                class="inline">
                <input name="search" placeholder="Search your reports" value="<?=findora_h($search)?>">
                <button>Search</button>
            </form>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Reference</th>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Date lost</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr><?php foreach($rows as $r):?><tr>
                        <td><?=findora_h($r['item_code'])?></td>
                        <td><?=findora_h($r['item_name'])?></td>
                        <td><?=findora_h($r['category'])?></td>
                        <td><?=findora_h($r['date_lost'])?></td>
                        <td><?=findora_h($r['location'])?></td>
                        <td>
                            <span class="status"><?=findora_h($r['status'])?></span>
                        </td>
                        <td><?php if((int)$r['claim_count']===0&&!in_array($r['status'],['Claim Pending','Returned'],true)):?><form method="post" onsubmit="return confirm('Remove this report?')">
                                <?php tokenField(); ?>
                                <input type="hidden" name="delete_id" value="<?=(int)$r['id']?>">
                                <button class="secondary">Delete</button>
                            </form><?php else:?>—<?php endif;?></td>
                    </tr><?php endforeach;if(!$rows):?><tr>
                        <td colspan="7">No reports found.</td>
                    </tr><?php endif;?>
                </table>
            </div>
            <p>
                <a class="btn" href="report%20lost.php">Report another lost item</a>
            </p>
        </section>
    </main>
    <script src="../../common/view/assets/form-validation.js"></script>
</body>
</html>
