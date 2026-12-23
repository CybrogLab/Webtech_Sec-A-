<?php
function reportListing($user, $code, $reason)
{
    $db = findora_db();
    $query = $db->prepare(
        "SELECT item_code FROM lost_items WHERE item_code=? AND status='Searching' UNION SELECT item_code FROM found_items WHERE item_code=? AND status IN ('Active','Received by Officer','Claim Pending')"
    );
    $query->bind_param('ss', $code, $code);
    $query->execute();
    if (!$query->get_result()->fetch_row()) {
        return false;
    }
    $stmt = $db->prepare(
        "INSERT INTO reports (reporter_id,item_code,report_type,reason) VALUES (?,?,'Listing concern',?)"
    );
    $stmt->bind_param('iss', $user['user_id'], $code, $reason);
    $stmt->execute();
    $id = $stmt->insert_id;
    $db->query("UPDATE reports SET report_code=CONCAT('RPT-',id) WHERE id=$id");
    findora_log('report', 'listing', $code, 'Report RPT-' . $id);
    return true;
}
