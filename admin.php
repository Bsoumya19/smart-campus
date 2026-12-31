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
    } elseif ($action === 'delete_item') {
        $item_id = (int)($_POST['item_id'] ?? 0);
        if ($item_id > 0) {
            $conn->begin_transaction();
            try {
                // 1. Pehle item ki image ka naam nikalein (agar column मौजूद hai)
                $imgStmt = $conn->prepare("SELECT image_path FROM items WHERE id = ?");
                if ($imgStmt) {
                    $imgStmt->bind_param('i', $item_id);
                    $imgStmt->execute();
                    $imgRow = $imgStmt->get_result()->fetch_assoc();
                    if (!empty($imgRow['image_path']) && file_exists($imgRow['image_path'])) {
                        @unlink($imgRow['image_path']);
                    }
                }

                // 2. Foreign key error se bachne ke liye pehle is item ke claims delete karein
                $delClaims = $conn->prepare("DELETE FROM claims WHERE item_id = ?");
                $delClaims->bind_param('i', $item_id);
                $delClaims->execute();

                // 3. Ab item ko permanently delete karein
                $delItem = $conn->prepare("DELETE FROM items WHERE id = ?");
                $delItem->bind_param('i', $item_id);
                $delItem->execute();

                $conn->commit();
                set_flash($delItem->affected_rows > 0 ? '🗑️ Item permanently deleted.' : 'Item not found.', $delItem->affected_rows > 0 ? 'success' : 'error');
            } catch (Throwable $e) {
                $conn->rollback();
                set_flash('Delete failed: ' . $e->getMessage(), 'error');
            }
        }
    }
    redirect('admin.php');
}

$totalItems = (int)$conn->query("SELECT COUNT(*) AS c FROM items")->fetch_assoc()['c'];
$pendingCount = (int)$conn->query("SELECT COUNT(*) AS c FROM items WHERE approval_status = 'pending'")->fetch_assoc()['c'];
$returnedCount = (int)$conn->query("SELECT COUNT(*) AS c FROM items WHERE status = 'returned'")->fetch_assoc()['c'];

$pending = $conn->query("SELECT i.id, i.title, i.item_type, i.category, i.description, i.secret_question, i.location, i.event_date, u.name AS reporter FROM items i JOIN users u ON u.id = i.user_id WHERE i.approval_status = 'pending' ORDER BY i.created_at DESC");
$claims = $conn->query("SELECT c.id, c.message, c.secret_answer, c.attempt_count, c.match_percentage, c.handover_otp, c.status, i.title, i.secret_question, i.secret_answer_hint, u.name AS claimant FROM claims c JOIN items i ON i.id = c.item_id JOIN users u ON u.id = c.claimant_id ORDER BY c.created_at DESC");
$allItems = $conn->query("SELECT i.id, i.title, i.item_type, i.category, i.location, i.approval_status, i.status, i.created_at, u.name AS reporter FROM items i JOIN users u ON u.id = i.user_id ORDER BY i.created_at DESC");

$page_title = 'Admin Dashboard';
require 'header.php';
?>
<style>
.admin-action-form { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
.admin-action-form button { display: inline-block !important; padding: 9px 16px; border: none; border-radius: 6px; color: white; cursor: pointer; font-weight: bold; }
.approve-btn { background: #16a34a; }
.reject-btn, .delete-btn { background: #dc2626; }
.delete-btn:hover { background: #b91c1c; }
.save-btn { background: #2563eb; }
.admin-action-form select, .admin-action-form input[type="text"] { padding: 8px; border-radius: 6px; border: 1px solid #ccc; }
</style>

<div class="page-heading">
    <div><p class="eyebrow">Administration</p><h1>Admin Dashboard</h1></div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a class="btn secondary" href="admin_claims.php">🛡️ Open Claim &amp; OTP Panel</a>
        <a class="btn" href="report.php?type=found">+ Log Found Item</a>
    </div>
</div>

<div class="grid three stats" style="margin-bottom: 30px;">
    <div class="stat"><span>Total Reports</span><strong><?= $totalItems ?></strong></div>
    <div class="stat"><span>Pending Approvals</span><strong><?= $pendingCount ?></strong></div>
    <div class="stat"><span>Returned Items</span><strong><?= $returnedCount ?></strong></div>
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
<div class="table-wrap"><table><thead><tr><th>Item / Claimant</th><th>Verification & Auto-Match</th><th>Status</th></tr></thead><tbody>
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
    <td><?= e(ucfirst($c['status'])) ?><?= ($c['status'] === 'approved' && ($c['handover_otp'] === 'VERIFIED' || $c['handover_otp'] === 'DONE')) ? '<br><strong>Handover Done</strong>' : '' ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<?php } else { ?>
    <div class="empty">No claim requests found.</div>
<?php } ?>

<h2 class="section-gap">All Hosted Items (Manage &amp; Delete)</h2>
<?php if ($allItems && $allItems->num_rows > 0) { ?>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Item</th><th>Reporter</th><th>Type</th><th>Approval</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php while ($item = $allItems->fetch_assoc()) { ?>
<tr>
    <td>#<?= (int)$item['id'] ?></td>
    <td><strong><?= e($item['title']) ?></strong><br><small><?= e($item['category']) ?> • <?= e($item['location']) ?></small></td>
    <td><?= e($item['reporter']) ?></td>
    <td><?= e(strtoupper($item['item_type'])) ?></td>
    <td><?= e(ucfirst($item['approval_status'])) ?></td>
    <td><?= e(ucfirst($item['status'])) ?></td>
    <td>
        <form method="post" class="admin-action-form" onsubmit="return confirm('Kya aap sach mein is item ko permanently delete karna chahte hain?');">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="delete_item">
            <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
            <button type="submit" class="delete-btn">🗑️ Delete</button>
        </form>
    </td>
</tr>
<?php } ?>
</tbody></table></div>
<?php } else { ?>
    <div class="empty">No hosted items found.</div>
<?php } ?>

<?php require 'footer.php'; ?>



