<?php if (!defined('FINDORA_VIEW')) exit; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= findora_h($appearance['theme']) ?>" data-accent="<?= findora_h($appearance['accent']) ?>" data-density="<?= findora_h($appearance['density']) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Findora | Database Workbench</title>
    <link rel="stylesheet" href="../../common/view/assets/findora.css">
    <link rel="stylesheet" href="../view/style.css">
</head>
<body>
    <main class="db-wrap">
        <h1>FINDORA / DATABASE WORKBENCH</h1>
        <p>
            <a href="../../dashboard.php">Overview</a> | <a href="dashboard.php">Back to Moderator Dashboard</a> |
            <a href="settings.php">Settings</a> | <a href="../../logout.php">Logout</a> | <a
                href="../../index.php">Home</a>
        </p><?php if($message): ?><p class="db-ok"><?= findora_h($message) ?></p><?php endif; if($error): ?><p class="db-msg"><?= findora_h($error) ?></p><?php endif; ?>
        <section id="categories">
            <h2>Categories — Create / Read / Update / Delete</h2>
            <form method="post"><?php tokenField(); ?>
                <input type="hidden" name="action" value="add_category">
                <input name="category_name" maxlength="100" placeholder="New category" required>
                <input name="description" maxlength="255" placeholder="Description">
                <button>Add Category</button>
            </form>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr><?php foreach($categories as $c): ?><tr>
                    <td><?= (int)$c['id'] ?></td>
                    <td><?= findora_h($c['category_name']) ?></td>
                    <td><?= findora_h($c['description']) ?></td>
                    <td><?= $c['is_active']?'Yes':'No' ?></td>
                    <td>
                        <form method="post"><?php tokenField(); ?>
                            <input type="hidden" name="action" value="update_category">
                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                            <input name="category_name" maxlength="100" value="<?= findora_h($c['category_name']) ?>" required>
                            <input name="description" maxlength="255" value="<?= findora_h($c['description']) ?>">
                            <select name="is_active">
                                <option value="1" <?= $c['is_active']?'selected':'' ?>>Active</option>
                                <option value="0" <?= !$c['is_active']?'selected':'' ?>>Inactive</option>
                            </select>
                            <button>Update</button>
                        </form>
                        <form method="post" onsubmit="return confirm('Delete category?')"><?php tokenField(); ?>
                            <input type="hidden" name="action" value="delete_category">
                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                            <button>Delete</button>
                        </form>
                    </td>
                </tr><?php endforeach; ?>
            </table>
        </section>
        <section id="users">
            <h2>Users — Read / Search / Update / Delete</h2>
            <form method="get">
                <input name="user_search" placeholder="Search loaded user list">
                <button>Filter page</button>
            </form>
            <table>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr><?php foreach($users as $u): ?><tr>
                    <td><?= findora_h($u['user_code']) ?></td>
                    <td><?= findora_h($u['name']) ?></td>
                    <td><?= findora_h($u['email']) ?></td>
                    <td><?= findora_h($u['role']) ?></td>
                    <td><?= findora_h($u['status']) ?></td>
                    <td><?php if ($u['role']==='moderator'): ?>Protected<?php else: ?><form method="post"><?php tokenField(); ?>
                            <input type="hidden" name="action" value="update_user">
                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                            <select name="status">
                                <option value="active" <?= $u['status']==='active'?'selected':'' ?>>Active</option>
                                <option value="pending" <?= $u['status']==='pending'?'selected':'' ?>>Pending</option>
                                <option value="suspended" <?= $u['status']==='suspended'?'selected':'' ?>>Suspended</option>
                            </select>
                            <button>Update</button>
                        </form>
                        <?php if ($u['role']!=='officer'): ?>
                        <form method="post" onsubmit="return confirm('Delete user?')"><?php tokenField(); ?>
                            <input type="hidden" name="action" value="delete_user">
                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                            <button>Delete</button>
                        </form><?php endif; ?><?php endif; ?>
                    </td>
                </tr><?php endforeach; ?>
            </table>
        </section>
        <section id="items">
            <h2>Lost / Found Listings — Read / Update / Delete</h2>
            <table>
                <tr>
                    <th>Type</th>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr><?php foreach($items as $i): ?><tr>
                    <td><?= findora_h($i['item_type']) ?></td>
                    <td><?= findora_h($i['item_code']) ?></td>
                    <td><?= findora_h($i['item_name']) ?></td>
                    <td><?= findora_h($i['category']) ?></td>
                    <td><?= findora_h($i['status']) ?></td>
                    <td><?php if((int)$i['claim_count']===0 && $i['item_location']!=='Handed to Officer'):?><form method="post"><?php tokenField(); ?>
                            <input type="hidden" name="action" value="update_item">
                            <input type="hidden" name="item_type" value="<?= findora_h($i['item_type']) ?>">
                            <input type="hidden" name="item_code" value="<?= findora_h($i['item_code']) ?>"><?php if($i['item_type']==='lost'):?><select
                                name="status">
                                <option>Searching</option>
                                <option>On Hold</option>
                                <option>Needs Correction</option>
                                <option>Removed</option>
                            </select><?php else:?><select name="status">
                                <option>Active</option>
                                <option>On Hold</option>
                                <option>Needs Correction</option>
                                <option>Removed</option>
                            </select><?php endif;?><button>Update</button>
                        </form>
                        <form method="post" onsubmit="return confirm('Delete listing?')"><?php tokenField(); ?>
                            <input type="hidden" name="action" value="delete_item">
                            <input type="hidden" name="item_type" value="<?= findora_h($i['item_type']) ?>">
                            <input type="hidden" name="item_code" value="<?= findora_h($i['item_code']) ?>">
                            <button>Delete</button>
                        </form><?php else:?><small>Claim history linked; use the claim workflow. This listing is
                            protected.</small><?php endif;?>
                    </td>
                </tr><?php endforeach; ?>
            </table>
        </section>
        <section id="claims">
            <h2>Claims — Live Read View</h2>
            <p>The Finder who reported an item and an Officer review and decide claims. Moderator can monitor all
                statuses here.</p>
            <table>
                <tr>
                    <th>Claim</th>
                    <th>Item</th>
                    <th>Owner</th>
                    <th>Proof</th>
                    <th>Status</th>
                    <th>Submitted</th>
                </tr><?php foreach($claims as $c): ?><tr>
                    <td><?= findora_h($c['claim_code']) ?></td>
                    <td><?= findora_h(($c['item_name']??'').' ('.$c['found_item_id'].')') ?></td>
                    <td><?= findora_h($c['owner_name']??'') ?></td>
                    <td><?php if(!empty($c['proof_file'])):?><a href="<?=findora_base_url()?>/document.php?claim=<?=urlencode($c['claim_code'])?>" target="_blank"
                            rel="noopener">View proof</a><?php endif;?></td>
                    <td><?= findora_h($c['status']) ?></td>
                    <td><?= findora_h($c['created_at']) ?></td>
                </tr><?php endforeach; if(!$claims): ?><tr>
                    <td colspan="6">No claims have been submitted yet.</td>
                </tr><?php endif; ?>
            </table>
        </section>
        <section id="applications">
            <h2>Officer Applications — Read / Update Decision</h2>
            <table>
                <tr>
                    <th>Application</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Organization</th>
                    <th>Authorization document</th>
                    <th>Status</th>
                    <th>Decision</th>
                </tr><?php foreach($apps as $a): ?><tr>
                    <td><?= findora_h($a['application_code']) ?></td>
                    <td><?= findora_h($a['full_name']) ?></td>
                    <td><?= findora_h($a['email']) ?></td>
                    <td><?= findora_h($a['org_name']) ?></td>
                    <td>
                        <a href="../../document.php?application=<?=urlencode($a['application_code'])?>" target="_blank" rel="noopener">View
                            document</a>
                    </td>
                    <td><?= findora_h($a['status']) ?></td>
                    <td><?php if(in_array($a['status'],['pending','needs-info'])): ?><form method="post"><?php tokenField(); ?>
                            <input type="hidden" name="action" value="update_application">
                            <input type="hidden" name="application_code" value="<?= findora_h($a['application_code']) ?>">
                            <select name="decision" required>
                                <option value="">Choose decision</option>
                                <option value="approve">Approve</option>
                                <option value="reject">Reject</option>
                                <option value="request-info">Request information</option>
                            </select>
                            <input name="notes" placeholder="Notes">
                            <button>Apply</button>
                        </form><?php else: ?>Closed<?php endif; ?></td>
                </tr><?php endforeach; ?>
            </table>
        </section>
        <section id="reports">
            <h2>User Reports — Read / Update</h2>
            <p>Only reports actually submitted into the reports table appear here. No demonstration reports are
                inserted.</p>
            <table>
                <tr>
                    <th>Reference</th>
                    <th>Reporter</th>
                    <th>Item</th>
                    <th>Type / Reason</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr><?php foreach($reports as $r): ?><tr>
                    <td><?=findora_h($r['report_code']??('RPT-'.$r['id']))?></td>
                    <td><?=findora_h($r['reporter_name']??'Unknown')?><?php if(!empty($r['reporter_email'])):?>
                        <br>
                        <small><?=findora_h($r['reporter_email'])?></small><?php endif;?>
                    </td>
                    <td><?=findora_h($r['item_code']??'—')?></td>
                    <td><?=findora_h($r['report_type'])?>
                        <br><?=findora_h($r['reason'])?>
                    </td>
                    <td><?=findora_h($r['status'])?></td>
                    <td><?=findora_h($r['created_at'])?></td>
                    <td>
                        <form method="post"><?php tokenField(); ?>
                            <input type="hidden" name="action" value="update_report">
                            <input type="hidden" name="report_id" value="<?=(int)$r['id']?>">
                            <select name="status">
                                <option <?=($r['status']==='New')?'selected':''?>>New</option>
                                <option <?=($r['status']==='Under Review')?'selected':''?>>Under Review</option>
                                <option <?=($r['status']==='Resolved')?'selected':''?>>Resolved</option>
                                <option <?=($r['status']==='Dismissed')?'selected':''?>>Dismissed</option>
                            </select>
                            <button>Save</button>
                        </form>
                    </td>
                </tr><?php endforeach;?><?php if(!$reports):?><tr>
                    <td colspan="7">No user reports have been submitted yet.</td>
                </tr><?php endif;?>
            </table>
        </section>
        <section id="history">
            <h2>Completed Handover History — Read only</h2>
            <p>Items are removed from the active found-item table after handover and are retained here for
                Moderator history.</p>
            <table>
                <tr>
                    <th>Item</th>
                    <th>Photo</th>
                    <th>Category</th>
                    <th>Owner</th>
                    <th>Reported by Finder</th>
                    <th>Received by Officer</th>
                    <th>Intake / Storage</th>
                    <th>Handed over by</th>
                    <th>Handover location / date</th>
                    <th>Claim</th>
                </tr><?php foreach($history as $h): ?><tr>
                    <td><?= findora_h($h['item_name']) ?> (<?= findora_h($h['item_code']) ?>)</td>
                    <td><?php if(!empty($h['image'])):?><a href="../../finder/uploads/<?=rawurlencode(basename($h['image']))?>" target="_blank"
                            rel="noopener">View photo</a><?php endif;?></td>
                    <td><?= findora_h($h['category']) ?></td>
                    <td><?= findora_h($h['recipient_name']) ?> / <?= findora_h($h['recipient_email']) ?></td>
                    <td><?= findora_h($h['finder_name']??(string)$h['finder_id']) ?></td>
                    <td><?= findora_h($h['received_by_name']??'Not received by Officer') ?><?php if($h['received_at']):?>
                        <br>
                        <small><?= findora_h($h['received_at']) ?></small><?php endif;?>
                    </td>
                    <td><?= findora_h($h['storage_location']??'') ?>
                        <br><?= findora_h($h['intake_notes']??'') ?>
                    </td>
                    <td><?= findora_h($h['completed_by_name']??(string)$h['completed_by']) ?></td>
                    <td><?= findora_h($h['handover_location']) ?>
                        <br><?= findora_h($h['handover_date']) ?>
                    </td>
                    <td><?= findora_h($h['claim_code']) ?></td>
                </tr><?php endforeach; if(!$history): ?><tr>
                    <td colspan="10">No completed handovers yet.</td>
                </tr><?php endif; ?>
            </table>
        </section>
        <section id="logs">
            <h2>Recent Activity Log — Read</h2>
            <table>
                <tr>
                    <th>When</th>
                    <th>Role</th>
                    <th>Action</th>
                    <th>Record</th>
                    <th>Details</th>
                </tr><?php foreach($logs as $l): ?><tr>
                    <td><?= findora_h($l['created_at']) ?></td>
                    <td><?= findora_h($l['user_role']) ?></td>
                    <td><?= findora_h($l['action']) ?></td>
                    <td><?= findora_h($l['entity_type'].' '.$l['entity_code']) ?></td>
                    <td><?= findora_h($l['details']) ?></td>
                </tr><?php endforeach; ?>
            </table>
        </section>
        <p class="mini">Protected Moderator workspace. Live data comes from the shared Findora database. Completed
            items appear in History and are removed from the active found-item list.</p>
        <script src="../../common/view/assets/form-validation.js"></script>
    </main>
</body>
</html>
