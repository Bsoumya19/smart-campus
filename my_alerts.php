<?php
require_once 'config.php';
require_once 'functions.php';
require_once 'location_intelligence.php';

require_login();

$uid = current_user_id();

// Manual / Instant Scan for existing items
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['scan_matches'])) {
    verify_csrf();

    $myItems = $conn->prepare("SELECT id, item_type, title, category, location, event_date FROM items WHERE user_id = ? AND status = 'active'");
    $myItems->bind_param('i', $uid);
    $myItems->execute();
    $myRes = $myItems->get_result();

    $insAlert = $conn->prepare("INSERT IGNORE INTO match_alerts (user_id, item_id, matched_item_id, match_score, message) VALUES (?, ?, ?, ?, ?)");

    while ($mine = $myRes->fetch_assoc()) {
        $oppType = ($mine['item_type'] === 'lost') ? 'found' : 'lost';
        $candStmt = $conn->prepare("SELECT id, title, location, event_date FROM items WHERE item_type = ? AND category = ? AND status = 'active' AND approval_status = 'approved' AND user_id != ?");
        $candStmt->bind_param('ssi', $oppType, $mine['category'], $uid);
        $candStmt->execute();
        $candRes = $candStmt->get_result();

        while ($cand = $candRes->fetch_assoc()) {
            similar_text(strtolower($mine['title']), strtolower($cand['title']), $sim);
            $score = ($sim / 100) * 60 + calculateLocationScore($mine['location'], $cand['location']);

            try {
                $days = abs((new DateTime($mine['event_date']))->diff(new DateTime($cand['event_date']))->days);
                if ($days == 0) $score += 15;
                elseif ($days <= 3) $score += 12;
                elseif ($days <= 7) $score += 9;
                elseif ($days <= 14) $score += 5;
            } catch (Exception $e) {}

            $matchScore = min(100, round($score));
            if ($matchScore >= 30) {
                $msg = 'Possible match found! Match Score: ' . $matchScore . '%';
                $insAlert->bind_param('iiiis', $uid, $mine['id'], $cand['id'], $matchScore, $msg);
                $insAlert->execute();
            }
        }
        $candStmt->close();
    }
    $insAlert->close();
    set_flash('Smart match scan completed!');
    redirect('my_alerts.php');
}

// Mark all alerts as read when page is opened
$markRead = $conn->prepare("UPDATE match_alerts SET is_read = 1 WHERE user_id = ? AND is_read = 0");
$markRead->bind_param('i', $uid);
$markRead->execute();
$markRead->close();

// Fetch alerts (only for approved & active matched items)
$stmt = $conn->prepare(
    "SELECT
        ma.id,
        ma.item_id,
        ma.matched_item_id,
        ma.match_score,
        ma.message,
        ma.created_at,
        i.title AS matched_title,
        i.item_type AS matched_type,
        i.category,
        i.location,
        i.event_date
     FROM match_alerts ma
     JOIN items i ON i.id = ma.matched_item_id
     WHERE ma.user_id = ? AND i.approval_status = 'approved' AND i.status = 'active'
     ORDER BY ma.created_at DESC"
);

$stmt->bind_param('i', $uid);
$stmt->execute();
$alerts = $stmt->get_result();

$page_title = 'My Match Alerts';
require 'header.php';
?>

<div class="page-heading">
    <div>
        <p class="eyebrow">Smart Matching</p>
        <h1>My Match Alerts</h1>
        <p class="muted">Possible matching items found for your lost or found reports.</p>
    </div>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <button type="submit" name="scan_matches" value="1" class="btn">Scan for Matches Now</button>
    </form>
</div>

<?php if ($alerts->num_rows > 0): ?>
    <div class="grid three item-grid">
        <?php while ($alert = $alerts->fetch_assoc()): ?>
            <div class="form-card">
                <span class="badge <?= e($alert['matched_type']) ?>"><?= e(strtoupper($alert['matched_type'])) ?></span>
                <h3><?= e($alert['matched_title']) ?></h3>
                <p><strong><?= e($alert['message']) ?></strong></p>
                <p><strong>Category:</strong> <?= e($alert['category']) ?></p>
                <p><strong>Location:</strong> <?= e($alert['location']) ?></p>
                <p><strong>Date:</strong> <?= e($alert['event_date']) ?></p>
                <small class="muted">Alert received: <?= e($alert['created_at']) ?></small><br><br>
                <a href="item.php?id=<?= (int)$alert['matched_item_id'] ?>" class="btn">View Matching Item</a>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="empty">
        No matching items found yet. Click <strong>"Scan for Matches Now"</strong> above or wait for new reports.
    </div>
<?php endif; ?>

<?php
$stmt->close();
require 'footer.php';
?>
