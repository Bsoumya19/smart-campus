<?php
require_once 'config.php';
require_once 'functions.php';
require_once 'location_intelligence.php';

require_login();

$errors = [];
$type = $_GET['type'] ?? ($_POST['item_type'] ?? 'lost');
if (!in_array($type, ['lost', 'found'], true)) $type = 'lost';

$categories = ['Electronics', 'Books & Notes', 'ID Card', 'Keys', 'Wallet / Purse', 'Clothing', 'Accessories', 'Other'];
$campusLocations = ['Main Block', 'Library', 'Canteen', 'Parking Area', 'Computer Lab', 'Classroom', 'Playground', 'Auditorium'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $type = $_POST['item_type'] ?? 'lost';
    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $secret_question = trim($_POST['secret_question'] ?? '');
    $secret_answer_hint = trim($_POST['secret_answer_hint'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $event_date = $_POST['event_date'] ?? '';

    if (!in_array($type, ['lost', 'found'], true)) $errors[] = 'Invalid report type.';
    if ($title === '' || strlen($title) > 120) $errors[] = 'Enter an item title (max 120 chars).';
    if (!in_array($category, $categories, true)) $errors[] = 'Choose a valid category.';
    if ($description === '' || strlen($description) > 3000) $errors[] = 'Enter a description.';
    if ($type === 'found' && ($secret_question === '' || $secret_answer_hint === '')) {
        $errors[] = 'For found items, both Secret Question and Expected Answer are required for ownership verification.';
    }
    if ($location === '' || strlen($location) > 180) $errors[] = 'Enter a valid campus location.';
    if ($event_date === '') $errors[] = 'Select the date.';

    $image_data = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed.';
        } elseif ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Image must be 2 MB or smaller.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['photo']['tmp_name']);
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($mime, $allowed, true)) {
                $errors[] = 'Only JPG, PNG or WEBP images allowed.';
            } else {
                $raw = file_get_contents($_FILES['photo']['tmp_name']);
                $image_data = 'data:' . $mime . ';base64,' . base64_encode($raw);
            }
        }
    }

    if (!$errors) {
        $uid = current_user_id();

        $dup = $conn->prepare("SELECT id FROM items WHERE user_id = ? AND item_type = ? AND title = ? AND event_date = ? AND created_at >= (NOW() - INTERVAL 1 MINUTE) LIMIT 1");
        $dup->bind_param('isss', $uid, $type, $title, $event_date);
        $dup->execute();
        $existing = $dup->get_result()->fetch_assoc();
        $dup->close();

        if ($existing) {
            set_flash('Your item report has already been submitted.');
            redirect('item.php?id=' . (int)$existing['id']);
        }

        if ($type !== 'found') {
            $secret_question = null;
            $secret_answer_hint = null;
        }

        $stmt = $conn->prepare('INSERT INTO items (user_id, item_type, title, category, description, secret_question, secret_answer_hint, location, event_date, image_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('isssssssss', $uid, $type, $title, $category, $description, $secret_question, $secret_answer_hint, $location, $event_date, $image_data);

        if (!$stmt->execute()) {
            $errors[] = 'Could not submit your report.';
        } else {
            $newItemId = $conn->insert_id;
            $stmt->close();

            $oppositeType = ($type === 'lost') ? 'found' : 'lost';
            $matchQuery = $conn->prepare("SELECT id, user_id, title, category, location, event_date FROM items WHERE item_type = ? AND category = ? AND status = 'active' AND id != ? AND user_id != ? LIMIT 100");
            $matchQuery->bind_param('ssii', $oppositeType, $category, $newItemId, $uid);
            $matchQuery->execute();
            $matchResults = $matchQuery->get_result();

            $alertQuery = $conn->prepare("INSERT IGNORE INTO match_alerts (user_id, item_id, matched_item_id, match_score, message) VALUES (?, ?, ?, ?, ?)");

            while ($candidate = $matchResults->fetch_assoc()) {
                $score = 0;
                similar_text(strtolower($title), strtolower($candidate['title']), $similarity);
                $score += ($similarity / 100) * 60;
                $score += calculateLocationScore($location, $candidate['location']);

                $timeScore = 0;
                try {
                    $daysDiff = abs((new DateTime($event_date))->diff(new DateTime($candidate['event_date']))->days);
                    if ($daysDiff == 0) $timeScore = 15;
                    elseif ($daysDiff <= 1) $timeScore = 14;
                    elseif ($daysDiff <= 3) $timeScore = 12;
                    elseif ($daysDiff <= 7) $timeScore = 9;
                    elseif ($daysDiff <= 14) $timeScore = 5;
                    elseif ($daysDiff <= 30) $timeScore = 2;
                } catch (Exception $e) {
                    $timeScore = 0;
                }

                $matchScore = min(100, round($score + $timeScore));
                if ($matchScore >= 30) {
                    $cId = (int)$candidate['id'];
                    $cUid = (int)$candidate['user_id'];
                    $m1 = 'A possible matching item was found! Match Score: ' . $matchScore . '%';
                    $alertQuery->bind_param('iiiis', $uid, $newItemId, $cId, $matchScore, $m1);
                    $alertQuery->execute();

                    $m2 = 'A new report matches your item! Match Score: ' . $matchScore . '%';
                    $alertQuery->bind_param('iiiis', $cUid, $cId, $newItemId, $matchScore, $m2);
                    $alertQuery->execute();
                }
            }
            $alertQuery->close();
            $matchQuery->close();

            set_flash('Your item report has been submitted.');
            redirect('item.php?id=' . $newItemId);
        }
    }
}

$page_title = 'Report an Item';
require 'header.php';
?>
<style>
input[type="date"] { color-scheme: dark; cursor: pointer; }
input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(1); cursor: pointer; opacity: 0.95; }
</style>

<div class="form-wrap wide">
    <div class="form-card">
        <p class="eyebrow">Help reunite an item with its owner</p>
        <h1>Report an item</h1>

        <?php foreach ($errors as $error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form method="post" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled=true;this.querySelector('button[type=submit]').textContent='Submitting...';">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <label>
                Report type
                <select name="item_type" id="itemTypeSelect" onchange="document.getElementById('ownershipBox').style.display=this.value==='found'?'block':'none';">
                    <option value="lost" <?= $type === 'lost' ? 'selected' : '' ?>>I lost an item</option>
                    <option value="found" <?= $type === 'found' ? 'selected' : '' ?>>I found an item</option>
                </select>
            </label>

            <label>
                Item name
                <input name="title" maxlength="120" required value="<?= e($_POST['title'] ?? '') ?>" placeholder="Example: Black water bottle">
            </label>

            <label>
                Category
                <select name="category" required>
                    <option value="">Select category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= ($_POST['category'] ?? '') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Description
                <textarea name="description" rows="4" maxlength="3000" required placeholder="Mention colour, brand or identifying details."><?= e($_POST['description'] ?? '') ?></textarea>
            </label>

            <div id="ownershipBox" style="display: <?= $type === 'found' ? 'block' : 'none' ?>;">
                <label>
                    Secret Challenge Question (Hidden from public, asked during claim) *
                    <input name="secret_question" maxlength="255" value="<?= e($_POST['secret_question'] ?? '') ?>" placeholder="Example: What is the lock-screen wallpaper or unique mark inside?">
                </label>

                <label>
                    Correct Expected Answer (Used by system & Admin to verify owner) *
                    <input name="secret_answer_hint" maxlength="255" value="<?= e($_POST['secret_answer_hint'] ?? '') ?>" placeholder="Example: Golden retriever dog wallpaper">
                </label>
            </div>

            <div class="grid two">
                <label>
                    Campus location
                    <input name="location" list="campusLocations" maxlength="180" required value="<?= e($_POST['location'] ?? '') ?>" placeholder="Type or select campus location">
                    <datalist id="campusLocations">
                        <?php foreach ($campusLocations as $place): ?>
                            <option value="<?= e($place) ?>">
                        <?php endforeach; ?>
                    </datalist>
                </label>

                <label>
                    📅 Date
                    <input type="date" name="event_date" required max="<?= date('Y-m-d') ?>" value="<?= e($_POST['event_date'] ?? date('Y-m-d')) ?>">
                </label>
            </div>

            <label>
                📷 Upload Photo (JPG, PNG, WEBP — max 2 MB)
                <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
            </label>

            <button type="submit" class="btn" style="width:100%;margin-top:12px;">
                🚀 Submit Item Report
            </button>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>





