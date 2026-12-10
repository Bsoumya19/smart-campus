```php
<?php
require_once 'config.php';
require_once 'functions.php';

require_login();

$uid = current_user_id();
$item_id = filter_input(INPUT_GET, 'item_id', FILTER_VALIDATE_INT);

if (!$item_id) {
    set_flash('Invalid item selected.', 'error');
    redirect('items.php');
}

$stmt = $conn->prepare("SELECT id, title, user_id, status, item_type, category, secret_question, secret_answer_hint FROM items WHERE id = ?");
$stmt->bind_param('i', $item_id);
$stmt->execute();
$found_item = $stmt->get_result()->fetch_assoc();

if (!$found_item || $found_item['item_type'] !== 'found' || $found_item['status'] !== 'active' || (int)$found_item['user_id'] === $uid) {
    set_flash('This item cannot be claimed.', 'error');
    redirect('items.php');
}

// Check existing claim & attempt count
$chk = $conn->prepare("SELECT id, attempt_count, status FROM claims WHERE item_id = ? AND claimant_id = ?");
$chk->bind_param('ii', $item_id, $uid);
$chk->execute();
$existingClaim = $chk->get_result()->fetch_assoc();

if ($existingClaim) {
    if ($existingClaim['status'] === 'approved') {
        set_flash('Your claim is already approved! Check your dashboard for the Handover OTP.');
        redirect('dashboard.php');
    }
    if ((int)$existingClaim['attempt_count'] >= 2) {
        set_flash('Security Lock: Maximum 2 verification attempts reached for this item.', 'error');
        redirect('item.php?id=' . $item_id);
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $secret_answer = trim($_POST['secret_answer'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!empty($found_item['secret_question']) && $secret_answer === '') {
        $error = 'Please answer the Secret Challenge Question.';
    } elseif ($message === '' || strlen($message) > 1500) {
        $error = 'Please provide additional ownership proof.';
    } else {
        // Calculate Answer Match Score
        $matchPct = 100;
        if (!empty($found_item['secret_answer_hint'])) {
            $expected = strtolower(preg_replace('/[^a-z0-9\s]/', '', $found_item['secret_answer_hint']));
            $given = strtolower(preg_replace('/[^a-z0-9\s]/', '', $secret_answer));
            similar_text($expected, $given, $pct);
            $matchPct = (int)round($pct);
        }

        // If answer similarity is too low (< 40%), count as failed attempt
        if ($matchPct < 40) {
            $newAttempts = $existingClaim ? ((int)$existingClaim['attempt_count'] + 1) : 1;

            if ($existingClaim) {
                $upd = $conn->prepare("UPDATE claims SET secret_answer = ?, message = ?, attempt_count = ?, match_percentage = ?, status = ? WHERE id = ?");
                $failStatus = ($newAttempts >= 2) ? 'rejected' : 'pending';
                $upd->bind_param('ssiisi', $secret_answer, $message, $newAttempts, $matchPct, $failStatus, $existingClaim['id']);
                $upd->execute();
            } else {
                $ins = $conn->prepare("INSERT INTO claims (item_id, claimant_id, message, secret_answer, attempt_count, match_percentage, status) VALUES (?, ?, ?, ?, 1, ?, 'pending')");
                $ins->bind_param('iissi', $item_id, $uid, $message, $secret_answer, $matchPct);
                $ins->execute();
            }

            $remaining = 2 - $newAttempts;
            if ($remaining <= 0) {
                set_flash('Verification Failed (2/2 attempts used). Your claim has been locked to prevent fraud.', 'error');
                redirect('item.php?id=' . $item_id);
            } else {
                $error = 'Incorrect verification answer! You have ' . $remaining . ' attempt remaining.';
            }
        } else {
            // Good match (>= 40%) -> Save as pending for Admin final OTP approval
            if ($existingClaim) {
                $upd = $conn->prepare("UPDATE claims SET secret_answer = ?, message = ?, match_percentage = ?, status = 'pending' WHERE id = ?");
                $upd->bind_param('ssii', $secret_answer, $message, $matchPct, $existingClaim['id']);
                $upd->execute();
            } else {
                $ins = $conn->prepare("INSERT INTO claims (item_id, claimant_id, message, secret_answer, attempt_count, match_percentage, status) VALUES (?, ?, ?, ?, 1, ?, 'pending')");
                $ins->bind_param('iissi', $item_id, $uid, $message, $secret_answer, $matchPct);
                $ins->execute();
            }

            set_flash('Answer Verified (' . $matchPct . '% Match)! Sent to Admin for final Handover OTP approval.');
            redirect('dashboard.php');
        }
    }
}

$page_title = 'Ownership Verification';
require 'header.php';
?>

<div class="form-wrap">
    <div class="form-card">
        <p class="eyebrow">TWO-STEP OWNERSHIP VERIFICATION</p>
        <h1>Claim: <?= e($found_item['title']) ?></h1>

        <p class="muted">
            Attempts used: <strong><?= $existingClaim ? (int)$existingClaim['attempt_count'] : 0 ?> / 2</strong>
        </p>

        <?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <?php if (!empty($found_item['secret_question'])): ?>
                <div class="notice" style="margin: 15px 0;">
                    <strong>Secret Challenge Question:</strong><br>
                    <?= e($found_item['secret_question']) ?>
                </div>

                <label>
                    Your Answer to Secret Question *
                    <input type="text" name="secret_answer" maxlength="500" required value="<?= e($_POST['secret_answer'] ?? '') ?>" placeholder="Enter exact answer known only to the owner">
                </label>
            <?php endif; ?>

            <label>
                Additional Proof / Description *
                <textarea name="message" rows="4" maxlength="1500" required><?= e($_POST['message'] ?? '') ?></textarea>
            </label>

            <button type="submit" class="btn">Verify Ownership & Submit Claim</button>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>
