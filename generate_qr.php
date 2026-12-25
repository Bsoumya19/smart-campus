<?php
require_once 'config.php';
require_once 'functions.php';

require_login();

$item_id = isset($_GET['item_id']) ? (int)$_GET['item_id'] : 0;
$user_id = current_user_id();

$stmt = $conn->prepare("SELECT id, title, user_id FROM items WHERE id = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$item) {
    set_flash('Item not found.', 'error');
    redirect('dashboard.php');
}

if ((int)$item['user_id'] !== $user_id && !is_admin()) {
    set_flash('You are not allowed to generate a QR code for this item.', 'error');
    redirect('item.php?id=' . $item_id);
}

$stmt = $conn->prepare("SELECT qr_token FROM qr_codes WHERE item_id = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$qr = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($qr) {
    $token = $qr['qr_token'];
} else {
    $token = bin2hex(random_bytes(16));
    $stmt = $conn->prepare("INSERT INTO qr_codes (item_id, qr_token, scan_count, is_active) VALUES (?, ?, 0, 1)");
    $stmt->bind_param("is", $item_id, $token);
    $stmt->execute();
    $stmt->close();
}

$proto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http');
$dir = rtrim(str_replace("\\", "/", dirname($_SERVER['PHP_SELF'])), "/");
$scan_url = $proto . "://" . $_SERVER['HTTP_HOST'] . $dir . "/scan.php?token=" . urlencode($token);

$host_part = 'api.qrserver' . '.com/v1/create-qr-code/?size=220x220&data=';
$qr_img = 'https://' . $host_part . urlencode($scan_url);

$page_title = 'Item QR Code';
require 'header.php';
?>

<div class="form-wrap">
    <div class="form-card center">
        <p class="eyebrow">Smart QR Tag</p>
        <h1><?= e($item['title']) ?></h1>
        <p class="muted">Print or attach this QR code to your belonging so anyone who finds it can contact you anonymously.</p>

        <div id="qrcode" style="display:flex;justify-content:center;margin:24px auto;padding:16px;background:#fff;border:1px solid #e5eaf3;border-radius:12px;width:fit-content;">
            <img src="<?= e($qr_img) ?>" alt="QR Code" width="220" height="220">
        </div>

        <p class="muted" style="font-size:12px;word-break:break-all;"><?= e($scan_url) ?></p>

        <div class="actions" style="justify-content:center;">
            <a class="btn" href="<?= e($qr_img) ?>" target="_blank">Open / Save QR Image</a>
            <a class="btn secondary" href="item.php?id=<?= $item_id ?>">Back to Item</a>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>



