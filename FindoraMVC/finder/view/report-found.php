<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Report Found Item | Findora</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="dashboard.php">FINDORA</a>
        <nav class="nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="my-found-items.php">My Items</a>
            <a href="claim-requests.php">Claims</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <section class="card">
            <h1>Report a found item</h1>
            <p class="muted">After submission the item becomes visible to Owners, Officers and the Moderator. The
                physical item initially remains with you until an Officer receives it.</p><?php if($flash):?><div
                class="alert alert-<?=findora_h($flash['type'])?>"><?=findora_h($flash['message'])?></div><?php endif;?><form method="post"
                action="report_found.php" enctype="multipart/form-data" id="foundForm" novalidate><?php tokenField(); ?>
                <label>Item name</label>
                <input name="itemname" minlength="2" maxlength="150" required>
                <label>Category</label>
                <select name="category" required>
                    <option value="">Select</option><?php foreach($cats as $c):?><option><?=findora_h($c['category_name'])?></option><?php endforeach;?>
                </select>
                <label>Date found</label>
                <input type="date" name="datefound" max="<?=date('Y-m-d')?>" required>
                <label>Location found</label>
                <input name="location" maxlength="180" required>
                <label>Description and identifying details</label>
                <textarea name="description" minlength="10" maxlength="2000" required></textarea>
                <label>Photo (optional)</label>
                <input type="file" name="photo" data-max-bytes="2097152"
                    accept="image/jpeg,image/png,image/gif,image/webp">
                <p>
                    <button>Save found-item report</button>
                </p>
            </form>
        </section>
    </main>
    <script src="../../common/view/assets/form-validation.js"></script>
</body>
</html>
