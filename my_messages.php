<?php
require_once 'config.php';
require_once 'functions.php';
require_login();

$user_id = current_user_id();
$stmt = $conn->prepare(
    "SELECT m.id, m.item_id, m.message, m.created_at, m.is_read, i.title
     FROM anonymous_messages m
     INNER JOIN items i ON m.item_id = i.id
     WHERE i.user_id = ?
     ORDER BY m.created_at DESC"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$messages = $stmt->get_result();

$page_title = 'My Messages';
require 'header.php';
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Anonymous Inbox</p>
        <h1>My Received Messages</h1>
        <p class="muted">Messages sent by campus members regarding your reported items.</p>
    </div>
    <a class="btn secondary" href="dashboard.php">← Back to Dashboard</a>
</div>

<?php if ($messages->num_rows > 0): ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Item</th><th>Message</th><th>Received Date</th></tr>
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
    <div class="empty">No anonymous messages received yet.</div>
<?php endif; ?>

<?php require 'footer.php'; ?>
