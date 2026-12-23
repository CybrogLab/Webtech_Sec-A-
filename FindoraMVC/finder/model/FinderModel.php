<?php
require_once dirname(__DIR__, 2) . '/common/model/WorkflowModel.php';

// Finder Model: database work stays here; the controllers and views handle HTTP/UI.
class FinderModel
{
    private mysqli $db;
    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function dashboardSummary(int $finderId): array
    {
        $summary = [];
        $queries = [
            'total' => 'SELECT COUNT(*) n FROM found_items WHERE finder_id=?',
            'active' =>
                "SELECT COUNT(*) n FROM found_items WHERE finder_id=? AND status NOT IN ('Removed','Handed Over')",
            'pending' =>
                "SELECT COUNT(*) n FROM claims c JOIN found_items f ON c.found_item_id=f.item_code WHERE f.finder_id=? AND c.status IN ('Pending','Under Review')",
            'returned' => 'SELECT COUNT(*) n FROM item_history WHERE finder_id=?'
        ];
        foreach ($queries as $key => $sql) {
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $finderId);
            $stmt->execute();
            $summary[$key] = (int) $stmt->get_result()->fetch_assoc()['n'];
        }
        // Completed items move from found_items to item_history.
        $summary['total'] += $summary['returned'];
        return $summary;
    }

    public function recentItems(int $finderId, int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT item_code,item_name,date_found,status FROM found_items WHERE finder_id=? ORDER BY id DESC LIMIT ?'
        );
        $stmt->bind_param('ii', $finderId, $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function updateFoundItem(string $code, int $finderId, string $status): bool
    {
        if (!in_array($status, ['Active', 'On Hold', 'Needs Correction'], true)) {
            throw new RuntimeException('Choose a valid item status.');
        }
        $check = $this->db->prepare('SELECT COUNT(*) n FROM claims WHERE found_item_id=?');
        $check->bind_param('s', $code);
        $check->execute();
        if ((int) $check->get_result()->fetch_assoc()['n'] > 0) {
            throw new RuntimeException(
                'This item has an active claim and cannot be changed by the Finder.'
            );
        }
        $stmt = $this->db->prepare(
            'UPDATE found_items SET status=? WHERE item_code=? AND finder_id=? AND item_location=\'With Finder\' AND status IN (\'Active\',\'On Hold\')'
        );
        $stmt->bind_param('ssi', $status, $code, $finderId);
        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            throw new RuntimeException('Item update failed.');
        }
        $this->log('update', 'found_item', $code, 'Finder item status changed');
        return true;
    }

    public function deleteFoundItem(string $code, int $finderId): bool
    {
        $claim = $this->db->prepare(
            'SELECT COUNT(*) n FROM claims c JOIN found_items f ON f.item_code=c.found_item_id WHERE f.item_code=? AND f.finder_id=? '
        );
        $claim->bind_param('si', $code, $finderId);
        $claim->execute();
        if ((int) $claim->get_result()->fetch_assoc()['n'] > 0) {
            throw new RuntimeException('This item has an active claim and cannot be deleted.');
        }
        $stmt = $this->db->prepare(
            'DELETE FROM found_items WHERE item_code=? AND finder_id=? AND item_location=\'With Finder\' AND status IN (\'Active\',\'On Hold\')'
        );
        $stmt->bind_param('si', $code, $finderId);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            $this->log('delete', 'found_item', $code, 'Finder item removed');
        }
        return $stmt->affected_rows > 0;
    }

    public function getLostReports(string $search = ''): array
    {
        if ($search !== '') {
            $like = '%' . $search . '%';
            $stmt = $this->db->prepare(
                "SELECT l.*,o.full_name owner_name FROM lost_items l JOIN owners o ON o.id=l.owner_id WHERE l.status='Searching' AND (l.item_name LIKE ? OR l.item_code LIKE ? OR l.category LIKE ? OR l.location LIKE ?) ORDER BY l.id DESC"
            );
            $stmt->bind_param('ssss', $like, $like, $like, $like);
        } else {
            $stmt = $this->db->prepare(
                "SELECT l.*,o.full_name owner_name FROM lost_items l JOIN owners o ON o.id=l.owner_id WHERE l.status='Searching' ORDER BY l.id DESC"
            );
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getProfile(int $finderId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM finders WHERE id=?');
        $stmt->bind_param('i', $finderId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function updateProfile(int $finderId, string $name, string $email, string $phone): void
    {
        $this->db->begin_transaction();
        try {
            $stmt = $this->db->prepare('UPDATE finders SET full_name=?,email=?,phone=? WHERE id=?');
            $stmt->bind_param('sssi', $name, $email, $phone, $finderId);
            $stmt->execute();
            $user = $this->db->prepare(
                "UPDATE users SET name=?,email=?,phone=? WHERE source_type='finders' AND source_id=?"
            );
            $user->bind_param('sssi', $name, $email, $phone, $finderId);
            $user->execute();
            $codeStmt = $this->db->prepare(
                "SELECT user_code FROM users WHERE source_type='finders' AND source_id=? LIMIT 1"
            );
            $codeStmt->bind_param('i', $finderId);
            $codeStmt->execute();
            $codeRow = $codeStmt->get_result()->fetch_assoc();
            $this->log(
                'update',
                'profile',
                $codeRow['user_code'] ?? (string) $finderId,
                'Finder profile updated'
            );
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    private function log(string $action, string $type, string $code, string $details): void
    {
        $role = 'finder';
        $stmt = $this->db->prepare(
            'INSERT INTO activity_logs(user_role,action,entity_type,entity_code,details) VALUES(?,?,?,?,?)'
        );
        $stmt->bind_param('sssss', $role, $action, $type, $code, $details);
        $stmt->execute();
    }
}
?>
