<?php
require_once __DIR__ . '/../../common/model/WorkflowModel.php';
function dashboardCounts($user)
{
    $db = findora_db();
    $workflow = new WorkflowModel($db);
    $counts = $workflow->getAdminStats();
    return [
        'Users' => $counts['users'],
        'Applications' => $db
            ->query("SELECT COUNT(*) FROM officer_applications WHERE status IN ('pending','needs-info')")
            ->fetch_row()[0],
        'Open reports' => $db
            ->query("SELECT COUNT(*) FROM reports WHERE status IN ('New','Under Review')")
            ->fetch_row()[0],
        'Handovers' => $counts['history']
    ];
}
function dashboardSearch($term)
{
    $sql = "SELECT user_code code,name title,CONCAT(role,' / ',status) detail FROM users";
    $stmt = findora_db()->prepare(
        "SELECT * FROM ($sql) records WHERE code LIKE ? OR title LIKE ? ORDER BY code DESC LIMIT 10"
    );
    $like = '%' . $term . '%';
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
