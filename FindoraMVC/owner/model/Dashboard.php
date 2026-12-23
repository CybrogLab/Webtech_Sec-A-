<?php
require_once __DIR__ . '/../../common/model/WorkflowModel.php';
function dashboardCounts($user)
{
    $db = findora_db();
    $workflow = new WorkflowModel($db);
    return $workflow->ownerDashboard($user['owner_id'], $user['user_id']);
}
function dashboardSearch($term)
{
    $sql =
        "SELECT item_code code,item_name title,location detail FROM found_items WHERE status IN ('Active','Received by Officer','Claim Pending')";
    $stmt = findora_db()->prepare(
        "SELECT * FROM ($sql) records WHERE code LIKE ? OR title LIKE ? ORDER BY code DESC LIMIT 10"
    );
    $like = '%' . $term . '%';
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
