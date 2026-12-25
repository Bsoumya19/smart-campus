<?php
require_once 'config.php';
require_once 'functions.php';
require_once 'location_intelligence.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(404);
    exit('Item not found.');
}

$stmt = $conn->prepare("SELECT i.*, u.name AS reporter FROM items i JOIN users u ON u.id = i.user_id WHERE i.id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

if (!$item) {
    http_response_code(404);
    exit('Item not found.');
}

$isOwner = is_logged_in() && (int)$item['user_id'] === current_user_id();
$isAdmin = is_admin();

if ($item['approval_status'] !== 'approved' && !$isOwner && !$isAdmin) {
    set_flash('This item is currently pending Admin approval. Please check back shortly.', 'error');
    redirect('items.php');
}

$already_claimed = false;
if (is_logged_in()) {
    $uid = current_user_id();
    $check = $conn->prepare('SELECT id FROM claims WHERE item_id = ? AND claimant_id = ?');
    $check->bind_param('ii', $id, $uid);
    $check->execute();
    $already_claimed = $check->get_result()->num_rows > 0;
}

$matches = [];
if ($item['status'] === 'active' && $item['approval_status'] === 'approved') {
    $oppositeType = ($item['item_type'] === 'lost') ? 'found' : 'lost';
    $matchQuery = $conn->prepare("SELECT id, title, item_type, category, location, event_date, image_name FROM items WHERE item_type = ? AND category = ? AND status = 'active' AND approval_status = 'approved' AND id != ? ORDER BY created_at DESC LIMIT 50");
    $matchQuery->bind_param('ssi', $oppositeType, $item['category'], $id);
    $matchQuery->execute();
    $matchResults = $matchQuery->get_result();

    while ($candidate = $matchResults->fetch_assoc()) {
        $score = 0;
        similar_text(strtolower($item['title']), strtolower($candidate['title']), $similarity);
        $score += ($similarity / 100) * 60;

        $locationScore = calculateLocationScore($item['location'], $candidate['location']);
        $score += $locationScore;
        $candidate['location_score'] = $locationScore;
        $candidate['campus_zone'] = getCampusZone($candidate['location']);

        $timeScore = 0;
        $daysDifference = null;
        $timeMatchLabel = 'No Date Match';

        try {
            $daysDifference = abs((new DateTime($item['event_date']))->diff(new DateTime($candidate['event_date']))->days);
            if ($daysDifference == 0) { $timeScore = 15; $timeMatchLabel = 'Same Day Match'; }
            elseif ($daysDifference <= 1) { $timeScore = 14; $timeMatchLabel = 'Very High Date Match'; }
            elseif ($daysDifference <= 3) { $timeScore = 12; $timeMatchLabel = 'High Date Match'; }
            elseif ($daysDifference <= 7) { $timeScore = 9; $timeMatchLabel = 'Good Date Match'; }
            elseif ($daysDifference <= 14) { $timeScore = 5; $timeMatchLabel = 'Possible Date Match'; }
            elseif ($daysDifference <= 30) { $timeScore = 2; $timeMatchLabel = 'Low Date Match'; }
        } catch (Exception $e) {
            $timeScore = 0;
        }

        $score += $timeScore;
        $candidate['time_score'] = $timeScore;
        $candidate['days_difference'] = $daysDifference;
        $candidate['time_match_label'] = $timeMatchLabel;
        $candidate['match_score'] = min(100, round($score));

        if ($score >= 30) $matches[] = $candidate;
    }
    $matchQuery->close();

    usort($matches, function ($a, $b) {
        if ($a['match_score'] == $b['match_score']) {
            return $b['location_score'] <=> $a['location_score'];
        }
        return $b['match_score'] <=> $a['match_score'];
    });
    $matches = array_slice($matches, 0, 5);
}

$page_title = $item['title'];
require 'header.php';
?>

<div class="detail-layout">
    <div>
        <?php if ($item['image_name']): ?>
            <img class="detail-image" src="<?= str_starts_with($item['image_name'], 'data:') ? e($item['image_name']) : 'uploads/' . e($item['image_name']) ?>" alt="Item photo">
        <?php else: ?>
            <div class="detail-image image-placeholder">No photo uploaded</div>
        <?php endif; ?>
    </div>

    <div class="detail-card">
        <span class="badge <?= e($item['item_type']) ?>"><?= e(strtoupper($item['item_type'])) ?> ITEM</span>
        <h1><?= e($item['title']) ?></h1>
        <p class="muted"><?= e($item['category']) ?> · Reported by <?= e($item['reporter']) ?></p>

        <?php if ($item['approval_status'] !== 'approved'): ?>
            <div class="notice">Approval Status: <?= e(ucfirst($item['approval_status'])) ?></div>
        <?php endif; ?>

        <div class="detail-row"><strong>Location</strong><span><?= e($item['location']) ?></span></div>
        <div class="detail-row"><strong>Campus Zone</strong><span><?= e(getCampusZone($item['location'])) ?></span></div>
        <div class="detail-row"><strong>Date</strong><span><?= e($item['event_date']) ?></span></div>
        <div class="detail-row"><strong>Status</strong><span><?= e(ucfirst($item['status'])) ?></span></div>

        <h3>Description</h3>
        <p class="description"><?= nl2br(e($item['description'])) ?></p>

        <?php if ($isOwner || $isAdmin): ?>
            <div style="margin: 15px 0; display: flex; gap: 10px; flex-wrap: wrap;">
                <a class="btn secondary" href="generate_qr.php?item_id=<?= (int)$item['id'] ?>">Generate QR Code</a>
                <a class="btn secondary" href="qr_history.php">QR Scan History</a>
            </div>
            <?php if (!empty($item['secret_question'])): ?>
                <div class="notice" style="margin-bottom: 15px;">
                    <strong>Verification Question:</strong> <?= e($item['secret_question']) ?><br>
                    <small>Expected Hint: <?= e($item['secret_answer_hint'] ?: 'None') ?></small>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div style="margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <?php if (!is_logged_in()): ?>
                <a class="btn" href="login.php">Log in to Claim This Item</a>
            <?php elseif ($item['item_type'] !== 'found'): ?>
                <span class="notice">This is a LOST report. Only FOUND items can be claimed.</span>
            <?php elseif ($item['approval_status'] !== 'approved'): ?>
                <span class="notice">Waiting for Admin approval before claims open.</span>
            <?php elseif ($item['status'] !== 'active'): ?>
                <span class="notice">This item has already been <?= e($item['status']) ?>.</span>
            <?php elseif ((int)$item['user_id'] === current_user_id()): ?>
                <span class="notice">You posted this item (Log in with a different student account to claim it).</span>
            <?php elseif ($already_claimed): ?>
                <span class="notice">You have already submitted a claim for this item.</span>
            <?php else: ?>
                <a class="btn" href="claim.php?item_id=<?= (int)$item['id'] ?>">Verify Ownership & Claim Item</a>
            <?php endif; ?>

            <?php if ($item['approval_status'] === 'approved' && $item['status'] === 'active' && !$isOwner): ?>
                <a class="btn secondary" href="send_message.php?item_id=<?= (int)$item['id'] ?>">Send Anonymous Message</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if ($item['approval_status'] === 'approved'): ?>
<div style="margin-top:40px;">
    <div class="page-heading">
        <div>
            <p class="eyebrow">SMART MATCHING SYSTEM</p>
            <h2>Possible Matching Items</h2>
        </div>
    </div>
    <?php if (!empty($matches)): ?>
        <div class="grid three item-grid">
            <?php foreach ($matches as $match): ?>
                <a class="item-card" href="item.php?id=<?= (int)$match['id'] ?>">
                    <?php if ($match['image_name']): ?>
                        <img src="<?= str_starts_with($match['image_name'], 'data:') ? e($match['image_name']) : 'uploads/' . e($match['image_name']) ?>" alt="Matching item photo">
                    <?php else: ?>
                        <div class="image-placeholder">No photo</div>
                    <?php endif; ?>
                    <div class="item-content">
                        <span class="badge <?= e($match['item_type']) ?>"><?= e(strtoupper($match['item_type'])) ?></span>
                        <h3><?= e($match['title']) ?></h3>
                        <p><?= e($match['category']) ?> · <?= e($match['location']) ?></p>
                        <p><strong>Match Score:</strong> <?= (int)$match['match_score'] ?>%</p>
                        <small><?= e($match['event_date']) ?></small>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty">No possible matching items found yet.</div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php require 'footer.php'; ?>
