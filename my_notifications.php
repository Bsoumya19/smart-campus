<?php
require_once 'config.php';
require_once 'functions.php';
require_login();

$user_id = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notification_id'])) {
    $notification_id = (int)$_POST['notification_id'];
    $update = $conn->prepare("UPDATE return_notifications n INNER JOIN items i ON n.item_id = i.id SET n.is_read = 1 WHERE n.id = ? AND i.user_id = ?");
    $update->bind_param("ii", $notification_id, $user_id);
    $update->execute();
    redirect('my_notifications.php');
}

$stmt = $conn->prepare(
    "SELECT n.id, n.item_id, n.message, n.created_at, n.is_read, i.title
     FROM return_notifications n
     INNER JOIN items i ON n.item_id = i.id
     WHERE i.user_id = ?
     ORDER BY n.created_at DESC"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$notifications = $stmt->get_result();

$page_title = 'Notifications';
require 'header.php';
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Updates</p>
        <h1>My Return Notifications</h1>
        <p class="muted">Alerts when your reported items are approved for handover or returned.</p>
    </div>
    <a class="btn secondary" href="dashboard.php">← Back to Dashboard</a>
</div>

<?php if ($notifications->num_rows > 0): ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Item</th><th>Notification</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
            <?php while ($row = $notifications->fetch_assoc()): ?>
                <tr>
                    <td><a href="item.php?id=<?= (int)$row['item_id'] ?>"><?= e($row['title']) ?></a></td>
                    <td><?= e($row['message']) ?></td>
                    <td><?= e($row['created_at']) ?></td>
                    <td>
                        <?php if ($row['is_read'] == 0): ?>
                            <form method="POST">
                                <input type="hidden" name="notification_id" value="<?= (int)$row['id'] ?>">
                                <button type="submit" class="btn">Mark Read</button>
                            </form>
                        <?php else: ?>
                            <span>Read</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="empty">No return notifications yet.</div>
<?php endif; ?>

<?php require 'footer.php'; ?>
