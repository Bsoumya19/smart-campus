<?php
require_once 'config.php';
require_once 'functions.php';

$token = trim($_GET['token'] ?? '');

if ($token === '') {
    set_flash('Invalid QR code link.', 'error');
    redirect('index.php');
}

$stmt = $conn->prepare("SELECT item_id FROM qr_codes WHERE qr_token = ? AND is_active = 1");
$stmt->bind_param("s", $token);
$stmt->execute();
$qr = $stmt->get_result()->fetch_assoc();

if (!$qr) {
    set_flash('This QR code is inactive or invalid.', 'error');
    redirect('index.php');
}

$item_id = (int)$qr['item_id'];

$upd = $conn->prepare("UPDATE qr_codes SET scan_count = scan_count + 1 WHERE qr_token = ?");
$upd->bind_param("s", $token);
$upd->execute();

$hist = $conn->prepare("INSERT INTO qr_scans (item_id) VALUES (?)");
$hist->bind_param("i", $item_id);
$hist->execute();

$itemStmt = $conn->prepare("SELECT title, category, item_type FROM items WHERE id = ?");
$itemStmt->bind_param("i", $item_id);
$itemStmt->execute();
$item = $itemStmt->get_result()->fetch_assoc();

$page_title = 'QR Tag Scanned';
require 'header.php';
?>

<div class="form-wrap">
    <div class="form-card center">
        <p class="eyebrow">QR Code Verified</p>
        <h1><?= e($item['title'] ?? 'Registered Campus Item') ?></h1>
        <p class="muted">Thank you for scanning this Smart Campus tag! Send an anonymous message to help return this item safely.</p>

        <div class="actions" style="justify-content: center;">
            <a class="btn" href="send_message.php?item_id=<?= $item_id ?>">Send Anonymous Message</a>
            <a class="btn secondary" href="item.php?id=<?= $item_id ?>">View Item Details</a>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
