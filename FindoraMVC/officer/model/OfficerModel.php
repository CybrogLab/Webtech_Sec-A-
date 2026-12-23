<?php
// Officer Model: database work stays here; controllers handle requests and views.
require_once dirname(__DIR__, 2) . '/common/model/WorkflowModel.php';

class OfficerModel
{
    private mysqli $db;
    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function submitApplication(array $data): string
    {
        $this->db->begin_transaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO officer_applications (full_name,email,phone,employee_id,org_name,org_type,designation,org_address,document_path,password_hash) VALUES (?,?,?,?,?,?,?,?,?,?)'
            );
            $stmt->bind_param(
                'ssssssssss',
                $data['name'],
                $data['email'],
                $data['phone'],
                $data['employee_id'],
                $data['organization'],
                $data['org_type'],
                $data['designation'],
                $data['address'],
                $data['document'],
                $data['password_hash']
            );
            $stmt->execute();
            $newId = (int) $stmt->insert_id;
            $code = 'APP-' . str_pad((string) $newId, 4, '0', STR_PAD_LEFT);
            $codeStmt = $this->db->prepare('UPDATE officer_applications SET application_code=? WHERE id=?');
            $codeStmt->bind_param('si', $code, $newId);
            $codeStmt->execute();
            $this->log(
                'registration',
                'officer_application',
                $code,
                'Officer application submitted for Moderator review'
            );
            $this->db->commit();
            return $code;
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function getItems(string $search = ''): array
    {
        $lost =
            "SELECT 'Lost' kind,l.item_code,l.item_name,l.category,l.description,l.location,l.status,o.full_name reporter_name,o.email reporter_email,NULL item_location,NULL storage_location,NULL received_at,NULL receiver_name,NULL intake_notes,(SELECT COUNT(*) FROM claims c WHERE c.lost_item_id=l.id) claim_count FROM lost_items l LEFT JOIN owners o ON o.id=l.owner_id WHERE l.status NOT IN ('Returned','Removed','Deleted')";
        $found =
            "SELECT 'Found' kind,f.item_code,f.item_name,f.category,f.description,f.location,f.status,fi.full_name reporter_name,fi.email reporter_email,f.item_location,f.storage_location,f.received_at,received.name receiver_name,f.intake_notes,(SELECT COUNT(*) FROM claims c WHERE c.found_item_id=f.item_code) claim_count FROM found_items f JOIN finders fi ON fi.id=f.finder_id LEFT JOIN users received ON received.id=f.received_by WHERE f.status NOT IN ('Removed','Handed Over')";
        if ($search !== '') {
            $like = '%' . $search . '%';
            $sql =
                $lost .
                ' AND (l.item_name LIKE ? OR l.item_code LIKE ? OR l.category LIKE ?) UNION ALL ' .
                $found .
                ' AND (f.item_name LIKE ? OR f.item_code LIKE ? OR f.category LIKE ?) ORDER BY kind,item_name';
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('ssssss', $like, $like, $like, $like, $like, $like);
        } else {
            $stmt = $this->db->prepare($lost . ' UNION ALL ' . $found . ' ORDER BY kind,item_name');
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    private function itemTable(string $type): string
    {
        if ($type === 'lost') {
            return 'lost_items';
        }
        if ($type === 'found') {
            return 'found_items';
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
                ? ['Searching', 'On Hold', 'Needs Correction']
                : ['Active', 'On Hold', 'Needs Correction'];
        if (!in_array($status, $allowed, true)) {
            throw new RuntimeException('That listing status cannot be set manually.');
        }
        $check = $this->db->prepare(
            'SELECT COUNT(*) n FROM claims WHERE ' .
                ($type === 'found'
                    ? 'found_item_id=?'
                    : 'lost_item_id IN (SELECT id FROM lost_items WHERE item_code=?)')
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
            throw new RuntimeException('Listing update failed.');
        }
        $this->log('update', 'item', $code, 'Officer changed listing status to ' . $status);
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
                throw new RuntimeException('This found item has an active claim and cannot be removed.');
            }
        } else {
            $check = $this->db->prepare(
                'SELECT COUNT(*) n FROM claims c JOIN lost_items l ON l.id=c.lost_item_id WHERE l.item_code=?'
            );
            $check->bind_param('s', $code);
            $check->execute();
            if ((int) $check->get_result()->fetch_assoc()['n'] > 0) {
                throw new RuntimeException(
                    'This lost report is referenced by claims and is retained for audit.'
                );
            }
        }
        $stmt = $this->db->prepare("DELETE FROM $table WHERE item_code=?");
        $stmt->bind_param('s', $code);
        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            throw new RuntimeException('The selected listing was not found.');
        }
        $this->log('delete', 'item', $code, 'Officer removed listing');
    }

    public function getClaims(): array
    {
        return $this->db
            ->query(
                'SELECT c.claim_code,c.found_item_id,c.status,c.additional_info,c.created_at,o.full_name owner_name,COALESCE(f.item_name,h.item_name) item_name FROM claims c LEFT JOIN owners o ON o.id=c.owner_id LEFT JOIN found_items f ON f.item_code=c.found_item_id LEFT JOIN item_history h ON h.item_code=c.found_item_id ORDER BY c.id DESC'
            )
            ->fetch_all(MYSQLI_ASSOC);
    }

    public function reviewClaim(string $claimCode, string $decision, string $notes, int $actorUserId): void
    {
        $workflow = new WorkflowModel($this->db);
        $workflow->reviewClaim($claimCode, 'officer', $actorUserId, $decision, $notes);
    }

    public function completeHandover(
        string $claimCode,
        string $location,
        string $date,
        string $notes,
        int $actorUserId
    ): void {
        $workflow = new WorkflowModel($this->db);
        $workflow->completeHandover($claimCode, 'officer', $actorUserId, $location, $date, $notes);
    }

    public function getHandovers(): array
    {
        return $this->db->query('SELECT * FROM handovers ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
    }

    private function log(string $action, string $type, string $code, string $details): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO activity_logs(user_role,action,entity_type,entity_code,details) VALUES('officer',?,?,?,?)"
        );
        $stmt->bind_param('ssss', $action, $type, $code, $details);
        $stmt->execute();
    }
}
?>
