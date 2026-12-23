<?php
class WorkflowModel
{
    private mysqli $db;
    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function createLostItem(int $ownerId, array $d): string
    {
        $this->db->begin_transaction();
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO lost_items(item_name,category,description,date_lost,location,image,status,owner_id) VALUES(?,?,?,?,?,?,'Searching',?)"
            );
            $stmt->bind_param(
                'ssssssi',
                $d['name'],
                $d['category'],
                $d['description'],
                $d['date'],
                $d['location'],
                $d['image'],
                $ownerId
            );
            $stmt->execute();
            $id = (int) $stmt->insert_id;
            $code = 'LST-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
            $u = $this->db->prepare('UPDATE lost_items SET item_code=? WHERE id=?');
            $u->bind_param('si', $code, $id);
            $u->execute();
            findora_log('create', 'lost_item', $code, 'Owner reported a lost item');
            $this->db->commit();
            return $code;
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function createFoundItem(int $finderId, array $d): string
    {
        $this->db->begin_transaction();
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO found_items(finder_id,item_name,category,description,date_found,location,image,item_location,status) VALUES(?,?,?,?,?,?,?,'With Finder','Active')"
            );
            $stmt->bind_param(
                'issssss',
                $finderId,
                $d['name'],
                $d['category'],
                $d['description'],
                $d['date'],
                $d['location'],
                $d['image']
            );
            $stmt->execute();
            $id = (int) $stmt->insert_id;
            $code = 'FND-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
            $u = $this->db->prepare('UPDATE found_items SET item_code=? WHERE id=?');
            $u->bind_param('si', $code, $id);
            $u->execute();
            findora_log('create', 'found_item', $code, 'Finder reported a found item');
            $this->db->commit();
            return $code;
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function getOwnerLostItems(int $ownerId): array
    {
        $s = $this->db->prepare(
            "SELECT * FROM lost_items WHERE owner_id=? AND status='Searching' ORDER BY id DESC"
        );
        $s->bind_param('i', $ownerId);
        $s->execute();
        return $s->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function getActiveFoundItems(string $search = ''): array
    {
        if ($search !== '') {
            $like = '%' . $search . '%';
            $s = $this->db->prepare(
                "SELECT f.*,fi.full_name AS finder_name FROM found_items f JOIN finders fi ON fi.id=f.finder_id WHERE f.status IN ('Active','Claim Pending','Received by Officer') AND (f.item_name LIKE ? OR f.item_code LIKE ? OR f.category LIKE ? OR f.description LIKE ?) ORDER BY f.id DESC"
            );
            $s->bind_param('ssss', $like, $like, $like, $like);
        } else {
            $s = $this->db->prepare(
                "SELECT f.*,fi.full_name AS finder_name FROM found_items f JOIN finders fi ON fi.id=f.finder_id WHERE f.status IN ('Active','Claim Pending','Received by Officer') ORDER BY f.id DESC"
            );
        }
        $s->execute();
        return $s->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function getFinderItems(int $finderId): array
    {
        $s = $this->db->prepare(
            "SELECT f.*,(SELECT COUNT(*) FROM claims c WHERE c.found_item_id=f.item_code) claim_count FROM found_items f WHERE f.finder_id=? AND f.status NOT IN ('Handed Over','Removed') ORDER BY f.id DESC"
        );
        $s->bind_param('i', $finderId);
        $s->execute();
        return $s->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function getOwnerClaims(int $ownerUserId): array
    {
        $s = $this->db->prepare(
            'SELECT c.*,COALESCE(f.item_name,h.item_name) item_name,COALESCE(f.item_code,h.item_code) item_code,COALESCE(f.location,h.found_location) AS found_location FROM claims c LEFT JOIN found_items f ON f.item_code=c.found_item_id LEFT JOIN item_history h ON h.item_code=c.found_item_id WHERE c.owner_user_id=? ORDER BY c.id DESC'
        );
        $s->bind_param('i', $ownerUserId);
        $s->execute();
        return $s->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function createClaim(
        int $ownerId,
        int $ownerUserId,
        int $lostId,
        string $foundCode,
        string $proof,
        string $info
    ): string {
        $this->db->begin_transaction();
        try {
            $lost = $this->db->prepare(
                "SELECT id FROM lost_items WHERE id=? AND owner_id=? AND status='Searching' FOR UPDATE"
            );
            $lost->bind_param('ii', $lostId, $ownerId);
            $lost->execute();
            if (!$lost->get_result()->fetch_assoc()) {
                throw new RuntimeException('Choose one of your own lost-item reports.');
            }

            // Lock the found record so simultaneous claim submissions cannot race
            // while its active status is checked and updated.
            $found = $this->db->prepare(
                "SELECT id FROM found_items WHERE item_code=? AND status IN ('Active','Claim Pending','Received by Officer') FOR UPDATE"
            );
            $found->bind_param('s', $foundCode);
            $found->execute();
            if (!$found->get_result()->fetch_assoc()) {
                throw new RuntimeException('That found item is no longer available for claims.');
            }

            $dupe = $this->db->prepare(
                "SELECT id FROM claims WHERE owner_user_id=? AND found_item_id=? AND status IN ('Pending','Under Review','Approved') LIMIT 1"
            );
            $dupe->bind_param('is', $ownerUserId, $foundCode);
            $dupe->execute();
            if ($dupe->get_result()->fetch_assoc()) {
                throw new RuntimeException('You already have an active claim for this found item.');
            }

            // One lost-item report can have only one active claim at a time.
            // This prevents the same Owner report from being used to claim several found items.
            $lostClaim = $this->db->prepare(
                "SELECT id FROM claims WHERE lost_item_id=? AND status IN ('Pending','Under Review','Approved') LIMIT 1 FOR UPDATE"
            );
            $lostClaim->bind_param('i', $lostId);
            $lostClaim->execute();
            if ($lostClaim->get_result()->fetch_assoc()) {
                throw new RuntimeException(
                    'This lost-item report already has an active claim. Wait for that claim to be decided before submitting another.'
                );
            }

            $stmt = $this->db->prepare(
                "INSERT INTO claims(found_item_id,owner_id,owner_user_id,lost_item_id,proof_file,additional_info,status) VALUES(?,?,?,?,?,?,'Pending')"
            );
            $stmt->bind_param('siiiss', $foundCode, $ownerId, $ownerUserId, $lostId, $proof, $info);
            $stmt->execute();
            $id = (int) $stmt->insert_id;
            $code = 'CLM-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
            $u = $this->db->prepare('UPDATE claims SET claim_code=? WHERE id=?');
            $u->bind_param('si', $code, $id);
            $u->execute();
            $i = $this->db->prepare("UPDATE found_items SET status='Claim Pending' WHERE item_code=?");
            $i->bind_param('s', $foundCode);
            $i->execute();
            $l = $this->db->prepare("UPDATE lost_items SET status='Claim Pending' WHERE id=?");
            $l->bind_param('i', $lostId);
            $l->execute();
            findora_log(
                'create',
                'claim',
                $code,
                'Owner submitted a claim; waiting for Finder or Officer review'
            );
            $this->db->commit();
            return $code;
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function getClaimsForReviewer(string $role, int $userId, string $status = ''): array
    {
        $base =
            'SELECT c.*,f.item_name AS found_name,f.category AS found_category,f.description AS found_description,f.location AS found_location,f.item_code AS found_code,f.finder_id,f.image AS found_image,f.item_location,f.storage_location,f.intake_notes,f.received_at,f.received_by,received.name AS received_by_name,o.full_name AS owner_name,o.email AS owner_email,l.item_name AS lost_name,l.category AS lost_category,l.description AS lost_description,l.location AS lost_location,l.image AS lost_image FROM claims c JOIN found_items f ON f.item_code=c.found_item_id JOIN owners o ON o.id=c.owner_id LEFT JOIN lost_items l ON l.id=c.lost_item_id LEFT JOIN users received ON received.id=f.received_by';
        if ($role === 'finder' && $status !== '') {
            $sql = $base . ' WHERE f.finder_id=? AND c.status=? ORDER BY c.id DESC';
            $s = $this->db->prepare($sql);
            $s->bind_param('is', $userId, $status);
        } elseif ($role === 'finder') {
            $sql = $base . ' WHERE f.finder_id=? ORDER BY c.id DESC';
            $s = $this->db->prepare($sql);
            $s->bind_param('i', $userId);
        } elseif ($status !== '') {
            $sql = $base . ' WHERE c.status=? ORDER BY c.id DESC';
            $s = $this->db->prepare($sql);
            $s->bind_param('s', $status);
        } else {
            $sql = $base . ' ORDER BY c.id DESC';
            $s = $this->db->prepare($sql);
        }
        $s->execute();
        $rows = $s->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($rows as &$r) {
            $r['match_score'] = $this->descriptionScore(
                (string) $r['lost_description'],
                (string) $r['found_description'],
                (string) $r['additional_info']
            );
        }
        unset($r);
        return $rows;
    }
    private function descriptionScore(string $lost, string $found, string $claim): float
    {
        // Percentage of distinct words shared by both descriptions. A human decides.
        $ownerWords = array_unique(explode(' ', mb_strtolower(trim($lost . ' ' . $claim))));
        $finderWords = array_unique(explode(' ', mb_strtolower(trim($found))));
        $same = array_intersect($ownerWords, $finderWords);
        $all = array_unique(array_merge($ownerWords, $finderWords));
        return round((100 * count($same)) / count($all), 1);
    }
    public function reviewClaim(
        string $code,
        string $role,
        int $actorUserId,
        string $decision,
        string $notes,
        ?int $finderId = null
    ): void {
        if (!in_array($role, ['finder', 'officer'], true)) {
            throw new RuntimeException(
                'Only the Finder who reported the item or an approved Officer can review this claim.'
            );
        }
        if (!in_array($decision, ['Approved', 'Rejected', 'Under Review'], true)) {
            throw new RuntimeException('Choose a valid claim decision.');
        }
        if (mb_strlen(trim($notes)) < 5) {
            throw new RuntimeException('Please write at least five characters explaining the review.');
        }
        $this->db->begin_transaction();
        try {
            $q = $this->db->prepare(
                'SELECT c.id,c.status,c.found_item_id,c.lost_item_id,f.finder_id,f.status AS item_status FROM claims c JOIN found_items f ON f.item_code=c.found_item_id WHERE c.claim_code=? FOR UPDATE'
            );
            $q->bind_param('s', $code);
            $q->execute();
            $r = $q->get_result()->fetch_assoc();
            if (!$r) {
                throw new RuntimeException('Claim not found.');
            }
            if ($r['status'] !== 'Pending' && $r['status'] !== 'Under Review') {
                throw new RuntimeException('This claim has already been decided.');
            }
            if ($role === 'finder' && (int) $r['finder_id'] !== (int) $finderId) {
                throw new RuntimeException('You can review claims only for items you reported.');
            }
            if ($decision === 'Approved' && $r['item_status'] === 'Approved for Handover') {
                throw new RuntimeException('Another claim for this item has already been approved.');
            }
            $by = ($role === 'officer' ? 'Officer user #' : 'Finder user #') . $actorUserId;
            $u = $this->db->prepare(
                'UPDATE claims SET status=?,review_notes=?,reviewed_by=?,reviewed_role=? WHERE id=?'
            );
            $u->bind_param('ssssi', $decision, $notes, $by, $role, $r['id']);
            $u->execute();
            if ($decision === 'Approved') {
                $f = $this->db->prepare(
                    "UPDATE found_items SET status='Approved for Handover' WHERE item_code=?"
                );
                $f->bind_param('s', $r['found_item_id']);
                $f->execute();
            }
            if ($decision === 'Rejected') {
                $count = $this->db->prepare(
                    "SELECT COUNT(*) n FROM claims WHERE found_item_id=? AND status IN ('Pending','Under Review') AND id<>?"
                );
                $count->bind_param('si', $r['found_item_id'], $r['id']);
                $count->execute();
                $otherPending = (int) $count->get_result()->fetch_assoc()['n'];
                if ($otherPending === 0) {
                    $f = $this->db->prepare(
                        "UPDATE found_items SET status=IF(item_location='Handed to Officer','Received by Officer','Active') WHERE item_code=? AND status='Claim Pending'"
                    );
                    $f->bind_param('s', $r['found_item_id']);
                    $f->execute();
                }
                if (!empty($r['lost_item_id'])) {
                    $active = $this->db->prepare(
                        "SELECT COUNT(*) n FROM claims WHERE lost_item_id=? AND id<>? AND status IN ('Pending','Under Review','Approved')"
                    );
                    $active->bind_param('ii', $r['lost_item_id'], $r['id']);
                    $active->execute();
                    $remaining = (int) $active->get_result()->fetch_assoc()['n'];
                    if ($remaining === 0) {
                        $l = $this->db->prepare(
                            "UPDATE lost_items SET status='Searching' WHERE id=? AND status='Claim Pending'"
                        );
                        $l->bind_param('i', $r['lost_item_id']);
                        $l->execute();
                    }
                }
            }
            findora_log('review', 'claim', $code, $decision . ' by ' . $role . ': ' . $notes);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function receiveItem(string $code, int $officerId, string $storage, string $notes): void
    {
        if (mb_strlen($storage) > 180 || $storage === '' || mb_strlen($notes) < 5) {
            throw new RuntimeException(
                'Enter the office storage location and intake notes (at least five characters).'
            );
        }
        $s = $this->db->prepare(
            "UPDATE found_items SET item_location='Handed to Officer',status=CASE WHEN status='Active' THEN 'Received by Officer' ELSE status END,received_by=?,received_at=NOW(),intake_notes=?,storage_location=? WHERE item_code=? AND item_location='With Finder' AND status IN ('Active','Claim Pending','Approved for Handover')"
        );
        $s->bind_param('isss', $officerId, $notes, $storage, $code);
        $s->execute();
        if ($s->affected_rows !== 1) {
            throw new RuntimeException('Item not found or it has already been received by the office.');
        }
        findora_log(
            'receive',
            'found_item',
            $code,
            'Officer received item. Storage: ' . $storage . '. ' . $notes
        );
    }

    public function completeHandover(
        string $claimCode,
        string $role,
        int $actorUserId,
        string $location,
        string $date,
        string $notes,
        ?int $finderId = null
    ): void {
        if (!in_array($role, ['finder', 'officer'], true)) {
            throw new RuntimeException(
                'Only the reporting Finder or an approved Officer can complete handover.'
            );
        }
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        if (!$dt || $dt->format('Y-m-d') !== $date || $date > date('Y-m-d')) {
            throw new RuntimeException('Enter a valid handover date.');
        }
        if (mb_strlen($location) > 180 || $location === '' || mb_strlen($notes) < 5) {
            throw new RuntimeException('Enter the handover location and a short handover note.');
        }
        $this->db->begin_transaction();
        try {
            $q = $this->db->prepare(
                'SELECT c.id AS claim_id,c.claim_code,c.found_item_id,c.status AS claim_status,c.owner_id,c.owner_user_id,c.lost_item_id,f.id AS found_id,f.finder_id,f.status AS item_status,f.item_name,f.category,f.description,f.date_found,f.location,f.image,f.item_location,f.received_by,f.received_at,f.intake_notes,f.storage_location,o.full_name AS recipient_name,o.email AS recipient_email FROM claims c JOIN found_items f ON f.item_code=c.found_item_id JOIN owners o ON o.id=c.owner_id WHERE c.claim_code=? FOR UPDATE'
            );
            $q->bind_param('s', $claimCode);
            $q->execute();
            $r = $q->get_result()->fetch_assoc();
            if (!$r) {
                throw new RuntimeException('Approved claim or active found item was not found.');
            }
            if ($r['claim_status'] !== 'Approved') {
                throw new RuntimeException('Only an approved claim can be handed over.');
            }
            if (
                $date < $r['date_found'] ||
                ($r['received_at'] && $date < substr($r['received_at'], 0, 10))
            ) {
                throw new RuntimeException('Handover cannot predate discovery or office intake.');
            }
            if ($role === 'finder' && (int) $r['finder_id'] !== (int) $finderId) {
                throw new RuntimeException(
                    'Only the Finder who reported this item can complete its handover.'
                );
            }
            if ($r['item_status'] !== 'Approved for Handover') {
                throw new RuntimeException('The found item is not approved for handover.');
            }
            // Only the current custodian can complete the physical handover.
            // Before office intake this is the reporting Finder; after intake it is an Officer.
            if ($r['item_location'] === 'Handed to Officer' && $role !== 'officer') {
                throw new RuntimeException(
                    'This item is in Office custody. A Local Officer must complete the handover.'
                );
            }
            if ($r['item_location'] === 'With Finder' && $role !== 'finder') {
                throw new RuntimeException(
                    'This item is still with the reporting Finder. The Finder must complete the handover.'
                );
            }
            if (!in_array($r['item_location'], ['With Finder', 'Handed to Officer'], true)) {
                throw new RuntimeException('The item custody state does not allow handover.');
            }
            $h = $this->db->prepare(
                "INSERT INTO handovers(item_code,claim_id,owner_id,recipient_name,recipient_email,location,handover_date,status,completed_by,notes) VALUES(?,?,?,?,?,?,?,'Completed',?,?)"
            );
            $h->bind_param(
                'siissssis',
                $r['found_item_id'],
                $r['claim_id'],
                $r['owner_id'],
                $r['recipient_name'],
                $r['recipient_email'],
                $location,
                $date,
                $actorUserId,
                $notes
            );
            $h->execute();
            $hist = $this->db->prepare(
                'INSERT INTO item_history(original_found_id,item_code,finder_id,item_name,category,description,date_found,found_location,image,item_location,received_by,received_at,intake_notes,storage_location,owner_id,owner_user_id,recipient_name,recipient_email,claim_code,handover_location,handover_date,completed_by,completion_notes) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
            );
            $histTypes = 'isissssss sisssii sssss is';
            $histTypes = str_replace(' ', '', $histTypes);
            $hist->bind_param(
                $histTypes,
                $r['found_id'],
                $r['found_item_id'],
                $r['finder_id'],
                $r['item_name'],
                $r['category'],
                $r['description'],
                $r['date_found'],
                $r['location'],
                $r['image'],
                $r['item_location'],
                $r['received_by'],
                $r['received_at'],
                $r['intake_notes'],
                $r['storage_location'],
                $r['owner_id'],
                $r['owner_user_id'],
                $r['recipient_name'],
                $r['recipient_email'],
                $r['claim_code'],
                $location,
                $date,
                $actorUserId,
                $notes
            );
            $hist->execute();
            $del = $this->db->prepare('DELETE FROM found_items WHERE id=?');
            $del->bind_param('i', $r['found_id']);
            $del->execute();
            $cl = $this->db->prepare(
                "UPDATE claims SET status='Handed Over',review_notes=CONCAT(COALESCE(review_notes,''),' | Handover completed: ',?) WHERE claim_code=?"
            );
            $cl->bind_param('ss', $notes, $claimCode);
            $cl->execute();
            // Any competing pending claim is closed; its linked lost report
            // returns to Searching because another person's claim was fulfilled.
            $resetOthers = $this->db->prepare(
                "UPDATE lost_items l JOIN claims c ON c.lost_item_id=l.id SET l.status='Searching' WHERE c.found_item_id=? AND c.claim_code<>? AND c.status IN ('Pending','Under Review') AND l.status='Claim Pending'"
            );
            $resetOthers->bind_param('ss', $r['found_item_id'], $claimCode);
            $resetOthers->execute();
            $others = $this->db->prepare(
                "UPDATE claims SET status='Rejected',review_notes=CONCAT(COALESCE(review_notes,''),' | Another verified claim completed handover') WHERE found_item_id=? AND claim_code<>? AND status IN ('Pending','Under Review')"
            );
            $others->bind_param('ss', $r['found_item_id'], $claimCode);
            $others->execute();
            if (!empty($r['lost_item_id'])) {
                $lost = $this->db->prepare("UPDATE lost_items SET status='Returned' WHERE id=?");
                $lostId = (int) $r['lost_item_id'];
                $lost->bind_param('i', $lostId);
                $lost->execute();
            }
            findora_log(
                'handover',
                'item',
                $r['found_item_id'],
                'Item handed to ' . $r['recipient_name'] . ' at ' . $location
            );
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function ownerDashboard(int $ownerId, int $ownerUserId): array
    {
        $s = $this->db->prepare('SELECT COUNT(*) total FROM lost_items WHERE owner_id=?');
        $s->bind_param('i', $ownerId);
        $s->execute();
        $lost = (int) $s->get_result()->fetch_assoc()['total'];
        $s = $this->db->prepare('SELECT COUNT(*) total FROM claims WHERE owner_user_id=?');
        $s->bind_param('i', $ownerUserId);
        $s->execute();
        $claims = (int) $s->get_result()->fetch_assoc()['total'];
        $s = $this->db->prepare(
            "SELECT COUNT(*) total FROM claims WHERE owner_user_id=? AND status IN ('Pending','Under Review')"
        );
        $s->bind_param('i', $ownerUserId);
        $s->execute();
        $pending = (int) $s->get_result()->fetch_assoc()['total'];
        return ['lost' => $lost, 'claims' => $claims, 'pending' => $pending];
    }
    public function getAdminStats(): array
    {
        $queries = [
            'users' => 'SELECT COUNT(*) n FROM users',
            'owners' => "SELECT COUNT(*) n FROM users WHERE role='owner'",
            'finders' => "SELECT COUNT(*) n FROM users WHERE role='finder'",
            'officers' => "SELECT COUNT(*) n FROM users WHERE role='officer' AND status='active'",
            'lost' => 'SELECT COUNT(*) n FROM lost_items',
            'found' => "SELECT COUNT(*) n FROM found_items WHERE status NOT IN ('Removed','Handed Over')",
            'pending_claims' => "SELECT COUNT(*) n FROM claims WHERE status IN ('Pending','Under Review')",
            'history' => 'SELECT COUNT(*) n FROM item_history',
            'reports' => 'SELECT COUNT(*) n FROM reports'
        ];
        $out = [];
        foreach ($queries as $k => $sql) {
            $out[$k] = (int) $this->db->query($sql)->fetch_assoc()['n'];
        }
        return $out;
    }
    public function getHistory(): array
    {
        return $this->db
            ->query('SELECT * FROM item_history ORDER BY completed_at DESC')
            ->fetch_all(MYSQLI_ASSOC);
    }
}
?>
