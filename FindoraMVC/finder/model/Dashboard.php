<?php
require_once __DIR__ . '/../../common/model/WorkflowModel.php';
require_once __DIR__ . '/FinderModel.php';
function dashboardCounts($user)
{
    $db = findora_db();
    $workflow = new WorkflowModel($db);
    $finder = new FinderModel($db);
    return $finder->dashboardSummary($user['finder_id']);
}
function dashboardSearch($term)
{
    $sql = "SELECT item_code code,item_name title,location detail FROM lost_items WHERE status='Searching'";
    $stmt = findora_db()->prepare(
        "SELECT * FROM ($sql) records WHERE code LIKE ? OR title LIKE ? ORDER BY code DESC LIMIT 10"
    );
    $like = '%' . $term . '%';
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
