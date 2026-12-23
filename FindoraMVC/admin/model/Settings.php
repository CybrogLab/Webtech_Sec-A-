<?php

function savePreference($db, $key, $v)
{
    $s = $db->prepare(
        'INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)'
    );
    $s->bind_param('ss', $key, $v);
    $s->execute();
}
