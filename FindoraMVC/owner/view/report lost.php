<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Report Lost Item | Findora</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="owner%20dashboard.php">FINDORA</a>
        <nav class="nav">
            <a href="owner%20dashboard.php">Dashboard</a>
            <a href="lost%20item.php">My Lost Items</a>
            <a href="matches.php">Matches</a>
            <a href="../../logout.php">Logout</a>
            <a href="<?=findora_base_url()?>/dashboard.php">Overview</a>
        </nav>
    </header>
    <main class="container">
        <section class="card">
            <h1>Report a lost item</h1>
            <p class="muted">Your report will be stored in Findora and visible to Finders, Local Officers and the
                Moderator.</p><?php if($message):?><div class="alert alert-error"><?=findora_h($message)?></div><?php endif;?><form
                method="post" enctype="multipart/form-data" id="lostForm" novalidate><?php tokenField(); ?><label>Item name
                </label>
                <input name="itemname" minlength="2" id="itemname" required maxlength="150" value="<?=findora_h($itemname)?>">
                <p class="error"><?=findora_h($itemnameErr)?></p>
                <label>Category</label>
                <select name="category" id="category" required>
                    <option value="">Select category</option><?php foreach($cats as $c):?><option value="<?=findora_h($c['category_name'])?>"
                        <?=$category===$c['category_name']?'selected':''?>><?=findora_h($c['category_name'])?></option><?php endforeach;?>
                </select>
                <p class="error"><?=findora_h($categoryErr)?></p>
                <label>Description / identifying details</label>
                <textarea name="description" id="description" minlength="10" maxlength="2000"
                    required><?=findora_h($description)?></textarea>
                <p class="error"><?=findora_h($descriptionErr)?></p>
                <label>Date lost</label>
                <input type="date" name="datelost" id="datelost" max="<?=date('Y-m-d')?>" required
                    value="<?=findora_h($datelost)?>">
                <p class="error"><?=findora_h($datelostErr)?></p>
                <label>Location lost</label>
                <input name="location" id="location" required maxlength="180" value="<?=findora_h($location)?>">
                <p class="error"><?=findora_h($locationErr)?></p>
                <label>Item image (optional)</label>
                <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp">
                <p class="error"><?=findora_h($imageErr)?></p>
                <button type="submit">Submit lost-item report</button>
            </form>
        </section>
    </main>
    <script src="../../common/view/assets/form-validation.js"></script>
</body>
</html>
