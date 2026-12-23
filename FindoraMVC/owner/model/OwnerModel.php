<?php

function ownerProfile($db, $user)
{
    $s = $db->prepare('SELECT * FROM owners WHERE id=?');
    $s->bind_param('i', $user['owner_id']);
    $s->execute();
    $profile = $s->get_result()->fetch_assoc();

    return $profile;
}

function saveOwner($db, $user, $fname, $email, $pn, $country, $city, $newPic, $pass)
{
    $db->begin_transaction();
    try {
        $s = $db->prepare(
            'UPDATE owners SET full_name=?,email=?,phone=?,country=?,city=?,profile_picture=?,password=IF(?=\'\',password,?) WHERE id=?'
        );
        $hash = $pass !== '' ? password_hash($pass, PASSWORD_DEFAULT) : '';
        $s->bind_param(
            'ssssssssi',
            $fname,
            $email,
            $pn,
            $country,
            $city,
            $newPic,
            $pass,
            $hash,
            $user['owner_id']
        );
        $s->execute();
        $u = $db->prepare(
            'UPDATE users SET name=?,email=?,phone=?,password_hash=IF(?=\'\',password_hash,?) WHERE id=?'
        );
        $u->bind_param('sssssi', $fname, $email, $pn, $pass, $hash, $user['user_id']);
        $u->execute();
        $db->commit();
    } catch (Throwable $error) {
        $db->rollback();
        throw $error;
    }
}

function recentLost($db, $user)
{
    $s = $db->prepare(
        'SELECT item_name,date_lost,status FROM lost_items WHERE owner_id=? ORDER BY id DESC LIMIT 5'
    );
    $s->bind_param('i', $user['owner_id']);
    $s->execute();
    $recentItems = $s->get_result()->fetch_all(MYSQLI_ASSOC);

    return $recentItems;
}

function recentClaims($db, $user)
{
    $s = $db->prepare(
        'SELECT c.claim_code,c.found_item_id,COALESCE(f.item_name,h.item_name) item_name,c.status,c.created_at FROM claims c LEFT JOIN found_items f ON f.item_code=c.found_item_id LEFT JOIN item_history h ON h.item_code=c.found_item_id WHERE c.owner_user_id=? ORDER BY c.id DESC LIMIT 5'
    );
    $s->bind_param('i', $user['user_id']);
    $s->execute();
    $recentClaims = $s->get_result()->fetch_all(MYSQLI_ASSOC);

    return $recentClaims;
}

function deleteLost($db, $id, $user)
{
    $check = $db->prepare('SELECT COUNT(*) n FROM claims WHERE lost_item_id=?');
    $check->bind_param('i', $id);
    $check->execute();
    if ((int) $check->get_result()->fetch_assoc()['n'] > 0) {
        $deleteMessage =
            'This report is linked to claim history and cannot be deleted. Its status is retained for your records.';
    } else {
        $s = $db->prepare(
            "DELETE FROM lost_items WHERE id=? AND owner_id=? AND status NOT IN ('Claim Pending','Returned')"
        );
        $s->bind_param('ii', $id, $user['owner_id']);
        $s->execute();
        $deleteMessage = $s->affected_rows
            ? 'Lost item removed.'
            : 'Item not found or it cannot be removed in its current status.';
    }

    return $deleteMessage;
}

function listLost($db, $user, $search)
{
    if ($search !== '') {
        $like = '%' . $search . '%';
        $s = $db->prepare(
            'SELECT l.*,(SELECT COUNT(*) FROM claims c WHERE c.lost_item_id=l.id) claim_count FROM lost_items l WHERE l.owner_id=? AND (l.item_name LIKE ? OR l.category LIKE ? OR l.item_code LIKE ?) ORDER BY l.id DESC'
        );
        $s->bind_param('isss', $user['owner_id'], $like, $like, $like);
    } else {
        $s = $db->prepare(
            'SELECT l.*,(SELECT COUNT(*) FROM claims c WHERE c.lost_item_id=l.id) claim_count FROM lost_items l WHERE l.owner_id=? ORDER BY l.id DESC'
        );
        $s->bind_param('i', $user['owner_id']);
    }
    $s->execute();
    $rows = $s->get_result()->fetch_all(MYSQLI_ASSOC);

    return $rows;
}

function matchingItems($lost, $foundRows)
{
    $matches = [];
    foreach ($foundRows as $candidate) {
        if (
            $candidate['category'] === $lost['category'] ||
            stripos($candidate['item_name'], $lost['item_name']) !== false
        ) {
            $matches[] = $candidate;
        }
    }
    return $matches;
}
