<?php
// Moderator Model: database access for the red/black Admin database workbench.
class AdminModel
{
    private mysqli $db;
    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function getUsers(): array
    {
        return $this->db
            ->query('SELECT id,user_code,name,email,role,status FROM users ORDER BY id DESC')
            ->fetch_all(MYSQLI_ASSOC);
    }
    public function getCategories(): array
    {
        return $this->db->query('SELECT * FROM categories ORDER BY id')->fetch_all(MYSQLI_ASSOC);
    }
    public function getItems(): array
    {
        $lost = $this->db
            ->query(
                "SELECT 'lost' item_type,l.item_code,l.item_name,l.category,l.status,NULL item_location,l.created_at,(SELECT COUNT(*) FROM claims c WHERE c.lost_item_id=l.id) claim_count FROM lost_items l WHERE l.status NOT IN ('Removed','Deleted','Returned') ORDER BY l.id DESC"
            )
            ->fetch_all(MYSQLI_ASSOC);
        $found = $this->db
            ->query(
                "SELECT 'found' item_type,f.item_code,f.item_name,f.category,f.status,f.item_location,f.created_at,(SELECT COUNT(*) FROM claims c WHERE c.found_item_id=f.item_code) claim_count FROM found_items f WHERE f.status NOT IN ('Removed','Handed Over') ORDER BY f.id DESC"
            )
            ->fetch_all(MYSQLI_ASSOC);
        return array_merge($lost, $found);
    }
    public function getClaims(): array
    {
        return $this->db
            ->query(
                'SELECT c.claim_code,c.found_item_id,c.status,c.created_at,c.proof_file,o.full_name owner_name,COALESCE(f.item_name,h.item_name) item_name FROM claims c LEFT JOIN owners o ON o.id=c.owner_id LEFT JOIN found_items f ON f.item_code=c.found_item_id LEFT JOIN item_history h ON h.item_code=c.found_item_id ORDER BY c.id DESC'
            )
            ->fetch_all(MYSQLI_ASSOC);
    }
    public function getReports(): array
    {
        return $this->db
            ->query(
                'SELECT r.*,u.name reporter_name,u.email reporter_email FROM reports r LEFT JOIN users u ON u.id=r.reporter_id ORDER BY r.id DESC'
            )
            ->fetch_all(MYSQLI_ASSOC);
    }
    public function updateReport(int $id, string $status, string $reviewedBy): void
    {
        if (!in_array($status, ['New', 'Under Review', 'Resolved', 'Dismissed'], true)) {
            throw new RuntimeException('Invalid report status.');
        }

        $stmt = $this->db->prepare('UPDATE reports SET status=?,reviewed_by=? WHERE id=?');
        $stmt->bind_param('ssi', $status, $reviewedBy, $id);
        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            throw new RuntimeException('Report update failed.');
        }
        $this->log('review', 'report', (string) $id, 'Report status changed to ' . $status);
    }
    public function getHistory(): array
    {
        return $this->db
            ->query(
                'SELECT h.*,f.full_name AS finder_name,received.name AS received_by_name,completed.name AS completed_by_name FROM item_history h LEFT JOIN finders f ON f.id=h.finder_id LEFT JOIN users received ON received.id=h.received_by LEFT JOIN users completed ON completed.id=h.completed_by ORDER BY h.completed_at DESC'
            )
            ->fetch_all(MYSQLI_ASSOC);
    }
    public function getApplications(): array
    {
        return $this->db
            ->query(
                'SELECT application_code,full_name,email,org_name,document_path,status,decision FROM officer_applications ORDER BY id DESC'
            )
            ->fetch_all(MYSQLI_ASSOC);
    }
    public function getRecentLogs(): array
    {
        return $this->db
            ->query('SELECT * FROM activity_logs ORDER BY id DESC LIMIT 12')
            ->fetch_all(MYSQLI_ASSOC);
    }
    public function getModeratorSettings(int $userId): array
    {
        $values = ['theme' => 'dark', 'accent' => 'red', 'density' => 'comfortable'];
        foreach ($values as $key => &$value) {
            $settingKey = 'moderator_' . $userId . '_' . $key;
            $stmt = $this->db->prepare('SELECT setting_value FROM settings WHERE setting_key=? LIMIT 1');
            $stmt->bind_param('s', $settingKey);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            if ($row) {
                $value = $row['setting_value'];
            }
        }
        unset($value);
        return $values;
    }

    public function reviewOfficerApplication(
        string $code,
        string $decision,
        string $role,
        string $verification,
        string $notes,
        int $reviewedBy
    ): void {
        $map = ['approve' => 'approved', 'reject' => 'rejected', 'request-info' => 'needs-info'];
        if (!isset($map[$decision])) {
            throw new RuntimeException('Invalid application decision.');
        }
        if ($role !== 'officer') {
            throw new RuntimeException('Officer applications can only create Officer accounts.');
        }
        $this->db->begin_transaction();
        try {
            $get = $this->db->prepare(
                'SELECT * FROM officer_applications WHERE application_code=? FOR UPDATE'
            );
            $get->bind_param('s', $code);
            $get->execute();
            $app = $get->get_result()->fetch_assoc();
            if (!$app) {
                throw new RuntimeException('Officer application not found.');
            }
            if (!in_array($app['status'], ['pending', 'needs-info'])) {
                throw new RuntimeException('Application already decided. Manage access in Users.');
            }
            $status = $map[$decision];

            $stmt = $this->db->prepare(
                'UPDATE officer_applications SET status=?,decision=?,requested_role=?,verification_result=?,notes=?,reviewed_by=?,reviewed_at=NOW() WHERE id=?'
            );
            $stmt->bind_param(
                'sssssii',
                $status,
                $decision,
                $role,
                $verification,
                $notes,
                $reviewedBy,
                $app['id']
            );
            $stmt->execute();
            if ($decision === 'approve') {
                $exists = $this->db->prepare('SELECT id,role FROM users WHERE email=?');
                $exists->bind_param('s', $app['email']);
                $exists->execute();
                $found = $exists->get_result()->fetch_assoc();
                if ($found && $found['role'] !== 'officer') {
                    throw new RuntimeException(
                        'This email already belongs to a different Findora role. The Officer application cannot replace that account.'
                    );
                }
                if (!$found) {
                    $userStatus = 'active';
                    $s = $this->db->prepare(
                        "INSERT INTO users(name,email,phone,password_hash,role,status,source_type,source_id) VALUES(?,?,?,?,'officer',?,'officer_applications',?)"
                    );
                    $s->bind_param(
                        'sssssi',
                        $app['full_name'],
                        $app['email'],
                        $app['phone'],
                        $app['password_hash'],
                        $userStatus,
                        $app['id']
                    );
                    $s->execute();
                    $uid = (int) $s->insert_id;
                    $userCode = 'USR-' . str_pad((string) $uid, 4, '0', STR_PAD_LEFT);
                    $u = $this->db->prepare('UPDATE users SET user_code=? WHERE id=?');
                    $u->bind_param('si', $userCode, $uid);
                    $u->execute();
                } else {
                    $userStatus = 'active';
                    $u = $this->db->prepare(
                        "UPDATE users SET status='active',role='officer',password_hash=?,source_type='officer_applications',source_id=? WHERE id=?"
                    );
                    $u->bind_param('sii', $app['password_hash'], $app['id'], $found['id']);
                    $u->execute();
                }
            } elseif ($decision === 'reject') {
                $u = $this->db->prepare(
                    "UPDATE users SET status='suspended' WHERE email=? AND role='officer'"
                );
                $u->bind_param('s', $app['email']);
                $u->execute();
            }
            $this->log(
                'review',
                'application',
                $code,
                'Officer application decision: ' . $decision . ' ' . $notes
            );
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    public function addCategory(string $name, string $description): void
    {
        $stmt = $this->db->prepare('INSERT INTO categories(category_name,description) VALUES(?,?)');
        $stmt->bind_param('ss', $name, $description);
        $stmt->execute();
        $this->log('create', 'category', (string) $stmt->insert_id, 'Category added');
    }
    public function updateCategory(int $id, string $name, string $description, int $active): void
    {
        $stmt = $this->db->prepare(
            'UPDATE categories SET category_name=?,description=?,is_active=? WHERE id=?'
        );
        $stmt->bind_param('ssii', $name, $description, $active, $id);
        $stmt->execute();
        $this->log('update', 'category', (string) $id, 'Category updated');
    }
    public function deleteCategory(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $this->log('delete', 'category', (string) $id, 'Category deleted');
    }
    public function updateUser(int $id, string $status): void
    {
        $stmt = $this->db->prepare("UPDATE users SET status=? WHERE id=? AND role<>'moderator'");
        $stmt->bind_param('si', $status, $id);
        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            throw new RuntimeException('No change. Moderator accounts are protected.');
        }
        $this->log('update', 'user', (string) $id, 'User status set to ' . $status);
    }
    public function deleteUser(int $id): void
    {
        $stmt = $this->db->prepare('SELECT source_type,source_id,role FROM users WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if (!$user) {
            throw new RuntimeException('User not found.');
        }
        if (($user['role'] ?? '') === 'moderator') {
            throw new RuntimeException('Moderator accounts cannot be deleted from this workbench.');
        }
        if (($user['role'] ?? '') === 'officer') {
            throw new RuntimeException(
                'Officer applications and verification history must be retained. Suspend the Officer account instead of deleting it.'
            );
        }
        if (($user['role'] ?? '') === 'owner' && !empty($user['source_id'])) {
            $check = $this->db->prepare(
                'SELECT (SELECT COUNT(*) FROM lost_items WHERE owner_id=?)+(SELECT COUNT(*) FROM claims WHERE owner_id=?) n'
            );
            $check->bind_param('ii', $user['source_id'], $user['source_id']);
            $check->execute();
            if ((int) $check->get_result()->fetch_assoc()['n'] > 0) {
                throw new RuntimeException(
                    'This Owner has listing/claim history. Suspend the account instead of deleting its history.'
                );
            }
        }
        if (($user['role'] ?? '') === 'finder' && !empty($user['source_id'])) {
            $check = $this->db->prepare(
                'SELECT (SELECT COUNT(*) FROM found_items WHERE finder_id=?)+(SELECT COUNT(*) FROM item_history WHERE finder_id=?) n'
            );
            $check->bind_param('ii', $user['source_id'], $user['source_id']);
            $check->execute();
            if ((int) $check->get_result()->fetch_assoc()['n'] > 0) {
                throw new RuntimeException(
                    'This Finder has item/history records. Suspend the account instead of deleting its history.'
                );
            }
        }
        $this->db->begin_transaction();
        try {
            if ($user['source_type'] === 'owners' && $user['source_id']) {
                $d = $this->db->prepare('DELETE FROM owners WHERE id=?');
                $d->bind_param('i', $user['source_id']);
                $d->execute();
            }
            if ($user['source_type'] === 'finders' && $user['source_id']) {
                $d = $this->db->prepare('DELETE FROM finders WHERE id=?');
                $d->bind_param('i', $user['source_id']);
                $d->execute();
            }
            $d = $this->db->prepare('DELETE FROM users WHERE id=?');
            $d->bind_param('i', $id);
            $d->execute();
            $this->log('delete', 'user', (string) $id, 'User account and role profile removed');
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    private function itemTable(string $type): string
    {
        if ($type === 'found') {
            return 'found_items';
        }
        if ($type === 'lost') {
            return 'lost_items';
        }
        throw new InvalidArgumentException('Invalid item type.');
    }
    public function updateItem(string $type, string $code, string $status): void
    {
        $table = $this->itemTable($type);
        if ($type === 'found') {
            $item = $this->db->prepare(
                "SELECT id FROM found_items WHERE item_code=? AND item_location='With Finder'"
            );
            $item->bind_param('s', $code);
            $item->execute();
            if (!$item->get_result()->fetch_row()) {
                throw new RuntimeException('Missing item or already in office custody.');
            }
        }
        $allowed =
            $type === 'lost'
                ? ['Searching', 'On Hold', 'Removed', 'Needs Correction']
                : ['Active', 'On Hold', 'Removed', 'Needs Correction'];
        if (!in_array($status, $allowed, true)) {
            throw new RuntimeException('That status is controlled by the claim and handover workflow.');
        }
        $check = $this->db->prepare(
            'SELECT COUNT(*) n FROM claims WHERE ' .
                ($type === 'found' ? 'found_item_id' : 'lost_item_id') .
                ($type === 'lost' ? ' IN (SELECT id FROM lost_items WHERE item_code=?)' : '=?')
        );
        $check->bind_param('s', $code);
        $check->execute();
        if ((int) $check->get_result()->fetch_assoc()['n'] > 0) {
            throw new RuntimeException(
                'This listing is referenced by claim history and cannot be manually changed.'
            );
        }
        $stmt = $this->db->prepare("UPDATE $table SET status=? WHERE item_code=?");
        $stmt->bind_param('ss', $status, $code);
        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            throw new RuntimeException('Listing status update failed.');
        }
        $this->log('update', 'item', $code, 'Item status: ' . $status);
    }
    public function deleteItem(string $type, string $code): void
    {
        $table = $this->itemTable($type);
        if ($type === 'found') {
            $item = $this->db->prepare(
                "SELECT id FROM found_items WHERE item_code=? AND item_location='With Finder'"
            );
            $item->bind_param('s', $code);
            $item->execute();
            if (!$item->get_result()->fetch_row()) {
                throw new RuntimeException('Missing item or already in office custody.');
            }
        }
        if ($type === 'found') {
            $check = $this->db->prepare('SELECT COUNT(*) n FROM claims WHERE found_item_id=? ');
            $check->bind_param('s', $code);
            $check->execute();
            if ((int) $check->get_result()->fetch_assoc()['n'] > 0) {
                throw new RuntimeException(
                    'This found item has an active claim. Resolve the claim or complete the handover before removal.'
                );
            }
        } else {
            $check = $this->db->prepare(
                'SELECT COUNT(*) n FROM claims c JOIN lost_items l ON l.id=c.lost_item_id WHERE l.item_code=?'
            );
            $check->bind_param('s', $code);
            $check->execute();
            if ((int) $check->get_result()->fetch_assoc()['n'] > 0) {
                throw new RuntimeException(
                    'This lost report is referenced by a claim and is retained for audit. Change its status instead of deleting it.'
                );
            }
        }
        $stmt = $this->db->prepare("DELETE FROM $table WHERE item_code=?");
        $stmt->bind_param('s', $code);
        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            throw new RuntimeException('The selected listing was not found.');
        }
        $this->log('delete', 'item', $code, 'Item removed by Moderator');
    }
    public function updateApplication(string $code, string $decision, string $notes, int $reviewedBy): void
    {
        $verification =
            $decision === 'approve'
                ? 'verified'
                : ($decision === 'request-info'
                    ? 'more-info'
                    : 'unverified');
        $this->reviewOfficerApplication($code, $decision, 'officer', $verification, $notes, $reviewedBy);
    }
    private function log(string $action, string $entity, string $code, string $details): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO activity_logs(user_role,action,entity_type,entity_code,details) VALUES('moderator',?,?,?,?)"
        );
        $stmt->bind_param('ssss', $action, $entity, $code, $details);
        $stmt->execute();
    }
}
?>
