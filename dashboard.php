<?php
require_once 'config.php';
require_once 'functions.php';

require_login();

$uid = current_user_id();

// Handle 1-Click "Send OTP to Admin"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_otp_admin'])) {
    $claim_id = (int)($_POST['claim_id'] ?? 0);

    $otpStmt = $conn->prepare(
        "SELECT c.id, c.handover_otp, i.id AS item_id, i.title
         FROM claims c
         JOIN items i ON c.item_id = i.id
         WHERE c.id = ? AND c.claimant_id = ? AND c.status = 'approved'"
    );
    $otpStmt->bind_param('ii', $claim_id, $uid);
    $otpStmt->execute();
    $otpRow = $otpStmt->get_result()->fetch_assoc();

    if ($otpRow && !empty($otpRow['handover_otp']) && $otpRow['handover_otp'] !== 'DONE') {
        $studentName = $_SESSION['user_name'] ?? 'Student';
        $msgText = "🔐 Handover OTP from " . $studentName . " for '" . $otpRow['title'] . "' is: " . $otpRow['handover_otp'];

        $ins = $conn->prepare("INSERT INTO anonymous_messages (item_id, message, is_read, created_at) VALUES (?, ?, 0, NOW())");
        $ins->bind_param('is', $otpRow['item_id'], $msgText);
        $ins->execute();

        set_flash('✅ Your 4-digit Handover OTP has been sent to the Admin!');
    }
    redirect('dashboard.php');
}

$flash = get_flash();

$stmt = $conn->prepare('SELECT COUNT(*) AS total FROM items WHERE user_id = ?');
$stmt->bind_param('i', $uid);
$stmt->execute();
$my_reports = (int)$stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare('SELECT COUNT(*) AS total FROM claims WHERE claimant_id = ?');
$stmt->bind_param('i', $uid);
$stmt->execute();
$my_claims = (int)$stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare('SELECT id,title,item_type,status,created_at FROM items WHERE user_id = ? ORDER BY created_at DESC LIMIT 6');
$stmt->bind_param('i', $uid);
$stmt->execute();
$items = $stmt->get_result();

$stmt = $conn->prepare(
    'SELECT c.id, c.message, c.status, c.handover_otp, c.created_at,
            i.id AS item_id, i.title
     FROM claims c
     JOIN items i ON c.item_id = i.id
     WHERE c.claimant_id = ?
     ORDER BY c.created_at DESC'
);
$stmt->bind_param('i', $uid);
$stmt->execute();
$claims = $stmt->get_result();

$page_title = 'My Dashboard';
require 'header.php';
?>

<?php if ($flash): ?>
    <div style="background:#dcfce7; color:#166534; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-weight:500;">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<div class="page-heading">
    <div>
        <p class="eyebrow">Your account</p>
        <h1>Hello, <?= e($_SESSION['user_name']) ?> 👋</h1>
        <p class="muted">Manage your reports and claim requests.</p>
    </div>
    <a class="btn" href="report.php">+ Report an Item</a>
</div>

<div style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
    <a class="btn secondary" href="my_alerts.php">Match Alerts</a>
    <a class="btn secondary" href="my_messages.php">My Messages</a>
    <a class="btn secondary" href="my_notifications.php">Notifications</a>
    <a class="btn secondary" href="qr_history.php">QR Scans</a>
    <?php if (is_admin()): ?>
        <a class="btn" href="admin_claims.php" style="background:#2563eb;">🛡️ Admin Claims &amp; OTP Panel</a>
    <?php endif; ?>
</div>

<div class="grid three stats">
    <div class="stat">
        <span>My reports</span>
        <strong><?= $my_reports ?></strong>
    </div>
    <div class="stat">
        <span>My claim requests</span>
        <strong><?= $my_claims ?></strong>
    </div>
    <div class="stat">
        <span>Account type</span>
        <strong><?= is_admin() ? 'Admin' : 'Student' ?></strong>
    </div>
</div>

<div class="section-heading">
    <h2>My claim requests &amp; Handover OTP</h2>
</div>

<?php if ($claims->num_rows > 0): ?>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Message</th>
                <th>Claim Status &amp; Handover OTP</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($claim = $claims->fetch_assoc()): ?>
            <tr>
                <td><a href="item.php?id=<?= (int)$claim['item_id'] ?>"><?= e($claim['title']) ?></a></td>
                <td><?= e($claim['message']) ?></td>
                <td>
                    <strong><?= e(ucfirst($claim['status'])) ?></strong>
                    <?php if ($claim['status'] === 'approved' && !empty($claim['handover_otp']) && $claim['handover_otp'] !== 'DONE'): ?>
                        <div style="margin-top:8px; padding:10px 14px; background:#eff6ff; border:1px solid #93c5fd; border-radius:8px; display:inline-block;">
                            <div style="font-size:12px; color:#1e40af;">🔐 Your Secret Handover OTP:</div>
                            <div style="font-size:22px; font-weight:bold; letter-spacing:4px; color:#1d4ed8; margin:4px 0;">
                                <?= e($claim['handover_otp']) ?>
                            </div>
                            <form method="POST" style="margin-top:6px;">
                                <input type="hidden" name="claim_id" value="<?= (int)$claim['id'] ?>">
                                <button type="submit" name="send_otp_admin" value="1" class="btn" style="padding:6px 12px; font-size:12px; background:#16a34a;">
                                    📩 Send OTP to Admin
                                </button>
                            </form>
                        </div>
                    <?php elseif ($claim['handover_otp'] === 'DONE'): ?>
                        <div style="margin-top:6px; color:#16a34a; font-weight:bold;">🎉 Handover Completed (Returned)</div>
                    <?php endif; ?>
                </td>
                <td><?= e($claim['created_at']) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
    <div class="empty">You have not submitted any claim requests yet.</div>
<?php endif; ?>

<div class="section-heading">
    <h2>My recent reports</h2>
    <a href="items.php">Browse all items →</a>
</div>

<?php if ($items->num_rows > 0): ?>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Type</th>
                <th>Status</th>
                <th>Reported</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($item = $items->fetch_assoc()): ?>
            <tr>
                <td><a href="item.php?id=<?= (int)$item['id'] ?>"><?= e($item['title']) ?></a></td>
                <td><?= e(ucfirst($item['item_type'])) ?></td>
                <td><?= e($item['status']) ?></td>
                <td><?= e($item['created_at']) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
    <div class="empty">You have not submitted any reports yet.</div>
<?php endif; ?>

<?php require 'footer.php'; ?>



