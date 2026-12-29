<?php
require_once 'config.php';
require_once 'functions.php';

require_admin();

// Handle OTP Verification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_otp'])) {
    verify_csrf();

    $claim_id = (int)($_POST['claim_id'] ?? 0);
    $entered_otp = trim($_POST['entered_otp'] ?? '');

    $stmt = $conn->prepare("SELECT item_id, handover_otp, status FROM claims WHERE id = ?");
    $stmt->bind_param("i", $claim_id);
    $stmt->execute();
    $c = $stmt->get_result()->fetch_assoc();

    if (!$c || $c['status'] !== 'approved') {
        set_flash('Invalid or unapproved claim.', 'error');
    } elseif ($c['handover_otp'] === 'DONE') {
        set_flash('OTP already verified and item returned.', 'error');
    } elseif ($entered_otp === '' || $entered_otp !== (string)$c['handover_otp']) {
        set_flash('❌ Incorrect OTP! Ask the student for their 4-digit OTP.', 'error');
    } else {
        $item_id = (int)$c['item_id'];

        $u1 = $conn->prepare("UPDATE claims SET handover_otp = 'DONE' WHERE id = ?");
        $u1->bind_param("i", $claim_id);
        $u1->execute();

        $u2 = $conn->prepare("UPDATE items SET status = 'returned' WHERE id = ?");
        $u2->bind_param("i", $item_id);
        $u2->execute();

        $u3 = $conn->prepare("UPDATE qr_codes SET is_active = 0 WHERE item_id = ?");
        $u3->bind_param("i", $item_id);
        $u3->execute();

        $msg = "Your item handover OTP was verified and item marked as returned.";
        $n1 = $conn->prepare("INSERT INTO return_notifications (item_id, message, is_read, created_at) VALUES (?, ?, 0, NOW())");
        $n1->bind_param("is", $item_id, $msg);
        $n1->execute();

        set_flash('🎉 OTP Verified! Item moved to Returned Items Box.');
    }
    redirect('admin_claims.php');
}

$flash = get_flash();

// 1. Active / Pending Claims (Not yet returned)
$sql = "SELECT c.id, c.item_id, c.claimant_id, c.message, c.secret_answer, c.match_percentage, c.status, c.handover_otp, c.created_at,
               i.title AS item_title, u.name AS student_name
        FROM claims c
        JOIN items i ON c.item_id = i.id
        JOIN users u ON c.claimant_id = u.id
        WHERE c.handover_otp IS NULL OR c.handover_otp != 'DONE'
        ORDER BY c.created_at DESC";
$result = $conn->query($sql);

// 2. Returned Items Box (Verified & Handed Over)
$retSql = "SELECT i.id, i.title, i.category, i.location, i.image_name, u.name AS owner_name, c.created_at AS claimed_at
           FROM items i
           JOIN claims c ON c.item_id = i.id AND c.handover_otp = 'DONE'
           JOIN users u ON c.claimant_id = u.id
           WHERE i.status = 'returned'
           ORDER BY c.id DESC";
$returnedItems = $conn->query($retSql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Claim & OTP Verification</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 30px; background: #f1f5f9; color: #1e293b; }
        .container { max-width: 960px; margin: auto; }
        .claim { background: white; padding: 20px; margin-bottom: 16px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); border-left: 5px solid #2563eb; }
        button { padding: 10px 18px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; margin: 5px 6px 5px 0; }
        .approve { background: #16a34a; color: white; }
        .reject { background: #dc2626; color: white; }
        .verify { background: #2563eb; color: white; }
        input[type="text"] { padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; width: 150px; font-size: 16px; letter-spacing: 3px; text-align: center; font-weight: bold; }
        .alert { padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; background: #dcfce7; color: #166534; font-weight: 600; }
        .alert.error { background: #fee2e2; color: #991b1b; }
        .returned-box { background: #f0fdf4; border: 2px solid #86efac; border-radius: 12px; padding: 22px; margin-top: 35px; }
        .returned-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 15px; margin-top: 15px; }
        .ret-card { background: white; padding: 15px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); border-top: 4px solid #16a34a; }
        .badge-ret { background: #dcfce7; color: #15803d; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>🛡️ Admin — Claim &amp; Handover OTP Panel</h2>
        <a href="dashboard.php" style="text-decoration:none; background:#334155; color:white; padding:8px 14px; border-radius:6px;">← Dashboard</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <h3>📋 Active Claim Requests</h3>
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($claim = $result->fetch_assoc()): ?>
            <div class="claim">
                <h3><?= e($claim['item_title']) ?> <small style="color:#64748b;">(Claim #<?= (int)$claim['id'] ?>)</small></h3>
                <p><strong>Claimant Student:</strong> <?= e($claim['student_name']) ?> (ID: <?= (int)$claim['claimant_id'] ?>)</p>
                <p><strong>Ownership Details:</strong> <?= e($claim['message']) ?></p>
                <?php if (!empty($claim['secret_answer'])): ?>
                    <p><strong>Secret Answer:</strong> <?= e($claim['secret_answer']) ?> (Match: <strong><?= (int)$claim['match_percentage'] ?>%</strong>)</p>
                <?php endif; ?>
                <p><strong>Status:</strong> <?= e(strtoupper($claim['status'])) ?></p>

                <?php if ($claim['status'] === 'pending'): ?>
                    <form method="POST" action="admin_claim_action.php">
                        <input type="hidden" name="claim_id" value="<?= (int)$claim['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <button class="approve" type="submit" name="action" value="approved">🔐 Generate OTP</button>
                        <button class="reject" type="submit" name="action" value="rejected">Reject</button>
                    </form>

                <?php elseif ($claim['status'] === 'approved'): ?>
                    <div style="background:#eff6ff; padding:12px; border-radius:8px; margin-top:10px;">
                        <p style="margin:0 0 8px; color:#1e40af; font-size:14px;">
                            ℹ️ OTP sent privately to <strong><?= e($claim['student_name']) ?></strong>. Ask the student for their 4-digit OTP (or check <a href="my_messages.php">My Messages</a>):
                        </p>
                        <form method="POST">
                            <input type="hidden" name="claim_id" value="<?= (int)$claim['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="text" name="entered_otp" maxlength="4" placeholder="Enter OTP" required>
                            <button class="verify" type="submit" name="verify_otp" value="1">✅ Verify OTP &amp; Mark Returned</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="background:white; padding:15px; border-radius:8px;">No pending or active claim requests.</p>
    <?php endif; ?>

    <!-- RETURNED ITEMS BOX -->
    <div class="returned-box">
        <h3 style="margin-top:0; color:#166534;">📦 Returned Items Box (Successfully Handed Over)</h3>
        <?php if ($returnedItems && $returnedItems->num_rows > 0): ?>
            <div class="returned-grid">
                <?php while ($ret = $returnedItems->fetch_assoc()): ?>
                    <div class="ret-card">
                        <span class="badge-ret">✔ RETURNED</span>
                        <h4 style="margin:8px 0 4px;"><?= e($ret['title']) ?></h4>
                        <p style="margin:0; font-size:13px; color:#475569;"><?= e($ret['category']) ?> · <?= e($ret['location']) ?></p>
                        <p style="margin:8px 0 0; font-size:13px;"><strong>Returned To:</strong> <?= e($ret['owner_name']) ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p style="color:#166534; margin-bottom:0;">No items have been returned yet.</p>
        <?php endif; ?>
    </div>

</div>
</body>
</html>

