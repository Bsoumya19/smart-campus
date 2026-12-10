<?php
require_once 'config.php';
require_once 'functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'item_approval') {
        $item_id = (int)($_POST['item_id'] ?? 0);
        $approval = $_POST['approval_status'] ?? '';
        if ($item_id > 0 && in_array($approval, ['approved', 'rejected'], true)) {
            $stmt = $conn->prepare("UPDATE items SET approval_status = ? WHERE id = ? AND approval_status = 'pending'");
            $stmt->bind_param('si', $approval, $item_id);
            $stmt->execute();
            set_flash($stmt->affected_rows > 0 ? 'Item decision saved.' : 'Could not update.', $stmt->affected_rows > 0 ? 'success' : 'error');
        }
    } elseif ($action === 'item_status') {
        $item_id = (int)($_POST['item_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        if ($item_id > 0 && in_array($status, ['active', 'returned', 'removed'], true)) {
            $stmt = $conn->prepare("UPDATE items SET status = ? WHERE id = ?");
            $stmt->bind_param('si', $status, $item_id);
            $stmt->execute();
            set_flash('Item status updated.');
        }
    } elseif ($action === 'claim_status') {
        $claim_id = (int)($_POST['claim_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        if ($claim_id > 0 && in_array($status, ['approved', 'rejected'], true)) {
            $conn->begin_transaction();
            try {
                $otp = ($status === 'approved') ? (string)random_int(1000, 9999) : null;
                $stmt = $conn->prepare("UPDATE claims SET status = ?, handover_otp = ? WHERE id = ?");
                $stmt->bind_param('ssi', $status, $otp, $claim_id);
                $stmt->execute();

                if ($status === 'approved') {
                    $rej = $conn->prepare("UPDATE claims c1 JOIN claims c2 ON c1.item_id = c2.item_id SET c1.status = 'rejected' WHERE c2.id = ? AND c1.id != ? AND c1.status = 'pending'");
                    $rej->bind_param('ii', $claim_id, $claim_id);
                    $rej->execute();

                    $notif = $conn->prepare("INSERT INTO return_notifications (item_id, message, is_read, created_at) SELECT c.item_id, CONCAT('Claim approved for: ', i.title, '. Ready for OTP handover.'), 0, NOW() FROM claims c JOIN items i ON i.id = c.item_id WHERE c.id = ?");
                    $notif->bind_param('i', $claim_id);
                    $notif->execute();
                }
                $conn->commit();
                set_flash('Claim updated.' . ($otp ? ' Handover OTP: ' . $otp : ''));
            } catch (Throwable $e) {
                $conn->rollback();
                set_flash('Claim update failed.', 'error');
            }
        }
    } elseif ($action === 'verify_otp') {
        $claim_id = (int)($_POST['claim_id'] ?? 0);
        $entered_otp = trim($_POST['entered_otp'] ?? '');
        if ($claim_id > 0 && $entered_otp !== '') {
            $stmt = $conn->prepare("SELECT item_id, handover_otp FROM claims WHERE id = ? AND status = 'approved'");
            $stmt->bind_param('i', $claim_id);
            $stmt->execute();
            $cData = $stmt->get_result()->fetch_assoc();

            if ($cData && $cData['handover_otp'] === $entered_otp) {
                $conn->begin_transaction();
                try {
                    $u1 = $conn->prepare("UPDATE items SET status = 'returned' WHERE id = ?");
                    $u1->bind_param('i', $cData['item_id']);
                    $u1->execute();

                    $u2 = $conn->prepare("UPDATE claims SET handover_otp = 'VERIFIED' WHERE id = ?");
                    $u2->bind_param('i', $claim_id);
                    $u2->execute();

                    $conn->commit();
                    set_flash('OTP Verified! Handover complete.');
                } catch (Throwable $e) {
                    $conn->rollback();
                    set_flash('Handover error.', 'error');
                }
            } else {
                set_flash('Invalid OTP!', 'error');
            }
        }
    }
    redirect('admin.php');
}

$totalItems = (int)$conn->query("SELECT COUNT(*) AS c FROM items")->fetch_assoc()['c'];
$pendingCount = (int)$conn->query("SELECT COUNT(*) AS c FROM items WHERE approval_status = 'pending'")->fetch_assoc()['c'];
$returnedCount = (int)$conn->query("SELECT COUNT(*) AS c FROM items WHERE status = 'returned'")->fetch_assoc()['c'];
$hotRes = $conn->query("SELECT location, COUNT(*) AS cnt FROM items GROUP BY location ORDER BY cnt DESC LIMIT 1");
$topHotspot = ($hotRes && $hotRes->num_rows > 0) ? $hotRes->fetch_assoc()['location'] : 'N/A';

$pending = $conn->query("SELECT i.id, i.title, i.item_type, i.category, i.description, i.secret_question, i.location, i.event_date, u.name AS reporter FROM items i JOIN users u ON u.id = i.user_id WHERE i.approval_status = 'pending' ORDER BY i.created_at DESC");
$items = $conn->query("SELECT i.id, i.title, i.item_type, i.status, i.approval_status, u.name AS reporter FROM items i JOIN users u ON u.id = i.user_id ORDER BY i.created_at DESC");
$claims = $conn->query("SELECT c.id, c.message, c.secret_answer, c.attempt_count, c.match_percentage, c.handover_otp, c.status, i.title, i.secret_question, i.secret_answer_hint, u.name AS claimant FROM claims c JOIN items i ON i.id = c.item_id JOIN users u ON u.id = c.claimant_id ORDER BY c.created_at DESC");

$page_title = 'Admin Dashboard';
require 'header.php';
?>
<style>
.admin-action-form { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
.admin-action-form button { display: inline-block !important; padding: 9px 16px; border: none; border-radius: 6px; color: white; cursor: pointer; font-weight: bold; }
.approve-btn { background: #16a34a; }
.reject-btn { background: #dc2626; }
.save-btn { background: #2563eb; }
.admin-action-form select, .admin-action-form input[type="text"] { padding: 8px; border-radius: 6px; border: 1px solid #ccc; }
</style>

<div class="page-heading">
    <div><p class="eyebrow">Administration</p><h1>Admin Dashboard</h1></div>
    <a class="btn" href="report.php?type=found">+ Log Found Item</a>
</div>

<div class="grid three stats" style="margin-bottom: 30px;">
    <div class="stat"><span>Total Reports</span><strong><?= $totalItems ?></strong></div>
    <div class="stat"><span>Pending Approvals</span><strong><?= $pendingCount ?></strong></div>
    <div class="stat"><span>Returned / Top Hotspot</span><strong><?= $returnedCount ?> Returned · <?= e($topHotspot) ?></strong></div>
</div>

<h2>Pending Item Reports</h2>
<?php if ($pending->num_rows > 0) { ?>
<div class="table-wrap"><table><thead><tr><th>Item</th><th>Reporter</th><th>Type</th><th>Category</th><th>Location</th><th>Date</th><th>Action</th></tr></thead><tbody>
<?php while ($p = $pending->fetch_assoc()) { ?>
<tr>
    <td><strong><?= e($p['title']) ?></strong><br><small><?= e($p['description']) ?></small><?= !empty($p['secret_question']) ? '<br><small><strong>Secret Q:</strong> ' . e($p['secret_question']) . '</small>' : '' ?></td>
    <td><?= e($p['reporter']) ?></td><td><?= e(strtoupper($p['item_type'])) ?></td><td><?= e($p['category']) ?></td><td><?= e($p['location']) ?></td><td><?= e($p['event_date']) ?></td>
    <td>
        <form method="post" class="admin-action-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="item_approval">
            <input type="hidden" name="item_id" value="<?= (int)$p['id'] ?>">
            <button type="submit" name="approval_status" value="approved" class="approve-btn">Approve</button>
            <button type="submit" name="approval_status" value="rejected" class="reject-btn">Reject</button>
        </form>
    </td>
</tr>
<?php } ?>
</tbody></table></div>
<?php } else { echo '<div class="empty">No pending item reports.</div>'; } ?>

<h2 class="section-gap">Claim Requests & Ownership Verification</h2>
<?php if ($claims->num_rows > 0) { ?>
<div class="table-wrap"><table><thead><tr><th>Item / Claimant</th><th>Verification & Auto-Match</th><th>Status</th><th>Action / OTP</th></tr></thead><tbody>
<?php while ($c = $claims->fetch_assoc()) { ?>
<tr>
    <td><strong><?= e($c['title']) ?></strong><br><?= e($c['claimant']) ?><br><small>Attempts: <?= (int)$c['attempt_count'] ?>/2</small></td>
    <td>
        <?php if (!empty($c['secret_question'])) { ?>
            <strong>Q:</strong> <?= e($c['secret_question']) ?><br>
            <strong>Expected:</strong> <?= e($c['secret_answer_hint'] ?: 'N/A') ?><br>
            <strong>Claimant:</strong> <strong><?= e($c['secret_answer']) ?></strong> (Auto-Match: <strong><?= (int)$c['match_percentage'] ?>%</strong>)<br><br>
        <?php } ?>
        <small><strong>Proof:</strong> <?= e($c['message']) ?></small>
    </td>
    <td><?= e(ucfirst($c['status'])) ?><?= ($c['status'] === 'approved' && $c['handover_otp'] === 'VERIFIED') ? '<br><strong>Handover Done</strong>' : '' ?></td>
    <td>
        <?php if ($c['status'] === 'pending') { ?>
            <form method="post" class="admin-action-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="claim_status">
                <input type="hidden" name="claim_id" value="<?= (int)$c['id'] ?>">
                <button type="submit" name="status" value="approved" class="approve-btn">Approve</button>
                <button type="submit" name="status" value="rejected" class="reject-btn">Reject</button>
            </form>
        <?php } elseif ($c['status'] === 'approved' && $c['handover_otp'] !== 'VERIFIED') { ?>
            <form method="post" class="admin-action-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="verify_otp">
                                <input type="hidden" name="claim_id" value="<?= (int)$c['id'] ?>">
                <input type="text" name="entered_otp" placeholder="Enter OTP" required>
                <button type="submit" class="save-btn">Verify OTP</button>
            </form>
        <?php } ?>
    </td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<?php } else { ?>
    <div class="empty">No claim requests found.</div>
<?php } ?>

<?php require 'footer.php'; ?>

