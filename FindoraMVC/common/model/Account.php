<?php

function accountByEmail($db, $email)
{
    $s = $db->prepare(
        'SELECT id,user_code,name,email,phone,password_hash,role,status FROM users WHERE email=? LIMIT 1'
    );
    $s->bind_param('s', $email);
    $s->execute();
    $u = $s->get_result()->fetch_assoc();

    return $u;
}

function ownerProfileId($db, $u)
{
    $q = $db->prepare('SELECT id FROM owners WHERE user_id=?');
    $q->bind_param('i', $u['id']);
    $q->execute();
    $row = $q->get_result()->fetch_assoc();

    return $row;
}

function finderProfileId($db, $u)
{
    $q = $db->prepare('SELECT id FROM finders WHERE user_id=?');
    $q->bind_param('i', $u['id']);
    $q->execute();
    $row = $q->get_result()->fetch_assoc();

    return $row;
}

function registerMember($db, $name, $email, $phone, $password, $role, $country, $city)
{
    $db->begin_transaction();
    try {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $status = 'active';
        $s = $db->prepare('INSERT INTO users(name,email,phone,password_hash,role,status) VALUES(?,?,?,?,?,?)');
        $s->bind_param('ssssss', $name, $email, $phone, $hash, $role, $status);
        $s->execute();
        $userId = (int) $s->insert_id;
        $code = 'USR-' . str_pad((string) $userId, 4, '0', STR_PAD_LEFT);
        $u = $db->prepare('UPDATE users SET user_code=? WHERE id=?');
        $u->bind_param('si', $code, $userId);
        $u->execute();
        if ($role === 'owner') {
            $o = $db->prepare(
                'INSERT INTO owners(user_id,full_name,email,phone,country,city,profile_picture,password) VALUES(?,?,?,?,?,?,\'\',?)'
            );
            $o->bind_param('issssss', $userId, $name, $email, $phone, $country, $city, $hash);
            $o->execute();
            $source = 'owners';
            $sourceId = (int) $o->insert_id;
        } else {
            $f = $db->prepare('INSERT INTO finders(user_id,full_name,email,phone) VALUES(?,?,?,?)');
            $f->bind_param('isss', $userId, $name, $email, $phone);
            $f->execute();
            $source = 'finders';
            $sourceId = (int) $f->insert_id;
        }
        $up = $db->prepare('UPDATE users SET source_type=?,source_id=? WHERE id=?');
        $up->bind_param('sii', $source, $sourceId, $userId);
        $up->execute();
        $db->commit();
    } catch (Throwable $error) {
        $db->rollback();
        throw $error;
    }
}

function hasModerator($db)
{
    $exists =
        (int) $db->query("SELECT COUNT(*) n FROM users WHERE role='moderator'")->fetch_assoc()['n'] > 0;

    return $exists;
}

function createModerator($db, $name, $email, $password)
{
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $role = 'moderator';
    $status = 'active';
    $s = $db->prepare('INSERT INTO users(name,email,password_hash,role,status) VALUES(?,?,?,?,?)');
    $s->bind_param('sssss', $name, $email, $hash, $role, $status);
    $s->execute();
    $id = (int) $s->insert_id;
    $code = 'USR-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
    $u = $db->prepare('UPDATE users SET user_code=? WHERE id=?');
    $u->bind_param('si', $code, $id);
    $u->execute();

    return $role;
}

function applicationFile($db, $application)
{
    $stmt = $db->prepare(
        'SELECT document_path AS filename FROM officer_applications WHERE application_code=?'
    );
    $stmt->bind_param('s', $application);

    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function finderProof($db, $claim, $user)
{
    $stmt = $db->prepare(
        'SELECT proof_file AS filename FROM claims c JOIN found_items f ON c.found_item_id=f.item_code WHERE c.claim_code=? AND f.finder_id=?'
    );
    $stmt->bind_param('si', $claim, $user['finder_id']);

    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function claimProof($db, $claim)
{
    $stmt = $db->prepare('SELECT proof_file AS filename FROM claims WHERE claim_code=?');
    $stmt->bind_param('s', $claim);

    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function accountStatus($db, $user)
{
    $check = $db->prepare('SELECT role,status FROM users WHERE id=? LIMIT 1');
    $check->bind_param('i', $user['user_id']);
    $check->execute();
    $current = $check->get_result()->fetch_assoc();

    return $current;
}

function recordActivity($db, $role, $action, $entity, $code, $details)
{
    $stmt = $db->prepare(
        'INSERT INTO activity_logs(user_role,action,entity_type,entity_code,details) VALUES(?,?,?,?,?)'
    );
    $stmt->bind_param('sssss', $role, $action, $entity, $code, $details);
    $stmt->execute();
}

function activeCategories()
{
    return findora_db()
        ->query('SELECT category_name FROM categories WHERE is_active=1 ORDER BY category_name')
        ->fetch_all(MYSQLI_ASSOC);
}
