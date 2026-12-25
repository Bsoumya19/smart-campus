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
        set_flash('Incorrect OTP! Ask the student for their 4-digit dashboard OTP.', 'error');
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

        set_flash('OTP Verified! Item marked as returned.');
    }
    redirect('admin_claims.php');
}

$flash = get_flash();

$sql = "SELECT id, item_id, claimant_id, message, secret_answer, match_percentage, status, handover_otp, created_at
        FROM claims
        ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Claim & OTP Verification</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f5f5f5; }
        .claim { background: white; padding: 20px; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        button { padding: 10px 18px; border: none; border-radius: 5px; cursor: pointer; margin: 5px 5px 5px 0; }
        .approve { background: #16a34a; color: white; }
        .reject { background: #dc2626; color: white; }
        .verify { background: #2563eb; color: white; }
        input[type="text"] { padding: 9px 12px; border: 1px solid #ccc; border-radius: 5px; width: 140px; font-size: 15px; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; background: #dcfce7; color: #166534; }
        .alert.error { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

<h2>Admin - Claim &amp; Handover OTP Verification</h2>

<?php if ($flash): ?>
    <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<?php if ($result && $result->num_rows > 0): ?>
    <?php while ($claim = $result->fetch_assoc()): ?>
        <div class="claim">
            <h3>Claim ID: <?= (int)$claim['id'] ?> (Item #<?= (int)$claim['item_id'] ?>)</h3>
            <p><strong>Student ID:</strong> <?= (int)$claim['claimant_id'] ?></p>
            <p><strong>Ownership Details:</strong> <?= e($claim['message']) ?></p>
            <?php if (!empty($claim['secret_answer'])): ?>
                <p><strong>Secret Answer:</strong> <?= e($claim['secret_answer']) ?> (Match: <?= (int)$claim['match_percentage'] ?>%)</p>
            <?php endif; ?>
            <p><strong>Status:</strong> <?= e(strtoupper($claim['status'])) ?></p>

            <?php if ($claim['status'] === 'pending'): ?>
                <form method="POST" action="admin_claim_action.php">
                    <input type="hidden" name="claim_id" value="<?= (int)$claim['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button class="approve" type="submit" name="action" value="approved">Approve &amp; Generate OTP</button>
                    <button class="reject" type="submit" name="action" value="rejected">Reject</button>
                </form>

            <?php elseif ($claim['status'] === 'approved'): ?>
                <?php if ($claim['handover_otp'] === 'DONE' || $claim['handover_otp'] === 'VERIFI'): ?>
                    <p style="color: #16a34a; font-weight: bold;">✅ Handover OTP Verified — Item Returned</p>
                <?php else: ?>
                    <form method="POST" style="margin-top: 10px;">
                        <input type="hidden" name="claim_id" value="<?= (int)$claim['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="text" name="entered_otp" maxlength="4" placeholder="4-digit OTP" required>
                        <button class="verify" type="submit" name="verify_otp" value="1">Verify OTP &amp; Complete Handover</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No claim requests available.</p>
<?php endif; ?>

<br>
<a href="index.php">← Back to Home</a>

</body>
</html>

