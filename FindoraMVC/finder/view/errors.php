<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!doctype html>
<link rel="stylesheet" href="../../common/view/assets/findora.css">
<main class="container card">
    <h1>Report not saved</h1><?php foreach($errors as $e):?><p class="error"><?=findora_h($e)?></p><?php endforeach;?><a class="btn"
        href="report-found.php">Back</a>
</main>