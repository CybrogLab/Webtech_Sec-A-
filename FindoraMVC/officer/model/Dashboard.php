<?php
require_once __DIR__ . '/../../common/model/WorkflowModel.php';
function dashboardCounts($user)
{
    $db = findora_db();
    $workflow = new WorkflowModel($db);
    return [
        'In office' => $db
            ->query("SELECT COUNT(*) FROM found_items WHERE item_location='Handed to Officer'")
            ->fetch_row()[0],
        'To review' => $db
            ->query("SELECT COUNT(*) FROM claims WHERE status IN ('Pending','Under Review')")
            ->fetch_row()[0],
        'Ready at office' => $db
            ->query(
                "SELECT COUNT(*) FROM found_items WHERE status='Approved for Handover' AND item_location='Handed to Officer'"
            )
            ->fetch_row()[0]
    ];
}
function dashboardSearch($term)
{
    $sql =
        "SELECT item_code code,item_name title,item_location detail FROM found_items WHERE status NOT IN ('Removed','Handed Over')";
    $stmt = findora_db()->prepare(
        "SELECT * FROM ($sql) records WHERE code LIKE ? OR title LIKE ? ORDER BY code DESC LIMIT 10"
    );
    $like = '%' . $term . '%';
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
