<?php
require_once 'config.php';
require_once 'functions.php';
require_login();

$user_id = current_user_id();

if (is_admin()) {
    // Admin ko saare messages (aur student ke OTP messages) dikhenge
    $stmt = $conn->prepare(
        "SELECT m.id, m.item_id, m.message, m.created_at, m.is_read, i.title
         FROM anonymous_messages m
         INNER JOIN items i ON m.item_id = i.id
         ORDER BY m.created_at DESC"
    );
} else {
    // Normal student ko sirf apne reported items ke messages dikhenge
    $stmt = $conn->prepare(
        "SELECT m.id, m.item_id, m.message, m.created_at, m.is_read, i.title
         FROM anonymous_messages m
         INNER JOIN items i ON m.item_id = i.id
         WHERE i.user_id = ?
         ORDER BY m.created_at DESC"
    );
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$messages = $stmt->get_result();

$page_title = 'My Messages';
require 'header.php';
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Anonymous Inbox</p>
        <h1><?= is_admin() ? 'All Campus & OTP Messages (Admin)' : 'My Received Messages' ?></h1>
        <p class="muted">Messages and Handover OTPs sent regarding reported items.</p>
    </div>
    <div style="display:flex; gap:10px;">
        <?php if (is_admin()): ?>
            <a class="btn" href="admin_claims.php" style="background:#2563eb;">🛡️ Verify OTP in Admin Panel</a>
        <?php endif; ?>
        <a class="btn secondary" href="dashboard.php">← Back to Dashboard</a>
    </div>
</div>

<?php if ($messages->num_rows > 0): ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Item</th><th>Message / OTP</th><th>Received Date</th></tr>
            </thead>
            <tbody>
            <?php while ($row = $messages->fetch_assoc()): ?>
                <tr>
                    <td><a href="item.php?id=<?= (int)$row['item_id'] ?>"><?= e($row['title']) ?></a></td>
                    <td><?= nl2br(e($row['message'])) ?></td>
                    <td><?= e($row['created_at']) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="empty">No messages received yet.</div>
<?php endif; ?>

<?php require 'footer.php'; ?>

