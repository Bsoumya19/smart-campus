<?php
require_once 'config.php';
require_once 'functions.php';
require_login();

$user_id = current_user_id();
$stmt = $conn->prepare(
    "SELECT q.item_id, q.scan_count, q.is_active, i.title, MAX(s.scanned_at) AS last_scanned
     FROM qr_codes q
     INNER JOIN items i ON q.item_id = i.id
     LEFT JOIN qr_scans s ON q.item_id = s.item_id
     WHERE i.user_id = ?
     GROUP BY q.item_id, q.scan_count, q.is_active, i.title
     ORDER BY last_scanned DESC"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$page_title = 'QR Scan History';
require 'header.php';
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">QR Tracking</p>
        <h1>QR Scan History</h1>
        <p class="muted">Track how many times your item QR tags have been scanned.</p>
    </div>
    <a class="btn secondary" href="dashboard.php">← Back to Dashboard</a>
</div>

<?php if ($result->num_rows > 0): ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Item</th><th>Total Scans</th><th>Last Scanned</th><th>QR Status</th><th>Tag</th></tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><a href="item.php?id=<?= (int)$row['item_id'] ?>"><?= e($row['title']) ?></a></td>
                    <td><strong><?= (int)$row['scan_count'] ?></strong></td>
                    <td><?= e($row['last_scanned'] ?? 'Not scanned yet') ?></td>
                    <td><?= $row['is_active'] ? 'Active' : 'Inactive' ?></td>
                    <td><a class="btn secondary" href="generate_qr.php?item_id=<?= (int)$row['item_id'] ?>">View QR</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="empty">No QR codes generated yet. Open any of your reported items and click "Generate QR Code".</div>
<?php endif; ?>

<?php require 'footer.php'; ?>
