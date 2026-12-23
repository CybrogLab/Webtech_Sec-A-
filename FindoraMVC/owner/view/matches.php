<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Possible Matches | Findora</title>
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
            <a href="submit%20claim.php">Submit Claim</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <h1>Possible matches</h1>
        <p class="muted">Live found-item records are compared with your own active lost reports. Review the
            description carefully before submitting a claim.</p><?php foreach($lostRows as $lost):?><section class="card">
            <h2><?=findora_h($lost['item_name'])?> <span class="status"><?=findora_h($lost['status'])?></span>
            </h2>
            <p><?=findora_h($lost['description'])?></p>
            <p class="small">Category: <?=findora_h($lost['category'])?> · Lost at <?=findora_h($lost['location'])?></p>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Found item</th>
                        <th>Found description</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Finder</th>
                        <th>Action</th>
                    </tr><?php $matches=$matchesById[$lost['id']];foreach($matches as $f):?><tr>
                        <td><?=findora_h($f['item_name'])?> (<?=findora_h($f['item_code'])?>)</td>
                        <td><?=findora_h($f['description'])?></td>
                        <td><?=findora_h($f['category'])?></td>
                        <td><?=findora_h($f['location'])?></td>
                        <td><?=findora_h($f['finder_name'])?></td>
                        <td>
                            <a class="btn"
                                href="submit%20claim.php?lost_item_id=<?=(int)$lost['id']?>&found_item=<?=urlencode($f['item_code'])?>">
                                Submit Claim</a>
                        </td>
                    </tr><?php endforeach;if(!$matches):?><tr>
                        <td colspan="6">No likely category/name match currently. Your report remains visible to
                            Finders and Officers.</td>
                    </tr><?php endif;?>
                </table>
            </div>
        </section><?php endforeach;if(!$lostRows):?><div class="card">No reports are currently searching. <a href="report%20lost.php">
                Report an item</a>.</div><?php endif;?>
    </main>
</body>
</html>
