<?php
require_once 'config.php';
require_once 'functions.php';

require_login();

$uid = current_user_id();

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

<div class="section-heading">
    <h2>My claim requests</h2>
</div>

<?php if ($claims->num_rows > 0): ?>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Message</th>
                <th>Claim Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($claim = $claims->fetch_assoc()): ?>
            <tr>
                <td><a href="item.php?id=<?= (int)$claim['item_id'] ?>"><?= e($claim['title']) ?></a></td>
                <td><?= e($claim['message']) ?></td>
                <td>
                    <?= e(ucfirst($claim['status'])) ?>
                    <?php if ($claim['status'] === 'approved' && !empty($claim['handover_otp'])): ?>
                        <br><strong>Handover OTP: <?= e($claim['handover_otp']) ?></strong>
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

<?php require 'footer.php'; ?>


