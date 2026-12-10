<?php
require_once 'config.php';
require_once 'functions.php';

$item_id = (int)($_GET['item_id'] ?? $_POST['item_id'] ?? 0);

if ($item_id <= 0) {
    set_flash('Invalid item selected.', 'error');
    redirect('items.php');
}

$check = $conn->prepare("SELECT id, title FROM items WHERE id = ?");
$check->bind_param("i", $item_id);
$check->execute();
$item = $check->get_result()->fetch_assoc();

if (!$item) {
    set_flash('Item not found.', 'error');
    redirect('items.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $message = trim($_POST['message'] ?? '');

    if ($message === '' || strlen($message) > 1500) {
        $error = 'Please enter a message (maximum 1500 characters).';
    } else {
        $stmt = $conn->prepare("INSERT INTO anonymous_messages (item_id, message) VALUES (?, ?)");
        $stmt->bind_param("is", $item_id, $message);
        $stmt->execute();

        set_flash('Your anonymous message was sent safely!');
        redirect('item.php?id=' . $item_id);
    }
}

$page_title = 'Send Anonymous Message';
require 'header.php';
?>

<div class="form-wrap">
    <div class="form-card">
        <p class="eyebrow">Privacy Protected</p>
        <h1>Message About: <?= e($item['title']) ?></h1>
        <p class="muted">Your identity will remain hidden. Share where the item can be picked up or ask a question.</p>

        <?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="item_id" value="<?= $item_id ?>">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <label>
                Your Message *
                <textarea name="message" rows="5" maxlength="1500" placeholder="Example: I left this item at the Main Block security desk..." required><?= e($_POST['message'] ?? '') ?></textarea>
            </label>

            <div class="actions">
                <button type="submit" class="btn">Send Anonymous Message</button>
                <a class="btn secondary" href="item.php?id=<?= $item_id ?>">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>
