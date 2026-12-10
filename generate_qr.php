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

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$scan_url = $scheme . "://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/scan.php?token=" . urlencode($token);
$scan_url = str_replace("\\", "/", $scan_url);

$page_title = 'Item QR Code';
require 'header.php';
?>

<script src="https://cloudflare.com"></script>

<div class="form-wrap">
    <div class="form-card center">
        <p class="eyebrow">Smart QR Tag</p>
        <h1><?= e($item['title']) ?></h1>
        <p class="muted">Print or attach this QR code to your belonging so anyone who finds it can contact you anonymously.</p>

        <div id="qrcode" style="display: flex; justify-content: center; margin: 24px auto; padding: 16px; background: #fff; border: 1px solid #e5eaf3; border-radius: 12px; width: fit-content;"></div>

        <div class="actions" style="justify-content: center;">
            <button type="button" class="btn" onclick="downloadQR()">Download QR Tag</button>
            <a class="btn secondary" href="item.php?id=<?= $item_id ?>">Back to Item</a>
        </div>
    </div>
</div>

<script>
new QRCode(document.getElementById("qrcode"), {
    text: <?= json_encode($scan_url) ?>,
    width: 200,
    height: 200,
    correctLevel: QRCode.CorrectLevel.H
});

function downloadQR() {
    var qrContainer = document.getElementById("qrcode");
    var img = qrContainer.querySelector("img");
    var canvas = qrContainer.querySelector("canvas");
    var imageURL = canvas ? canvas.toDataURL("image/png") : (img ? img.src : null);

    if (!imageURL) {
        alert("QR Code is still loading, please try again.");
        return;
    }
    var link = document.createElement("a");
    link.href = imageURL;
    link.download = "SmartCampus_QR_Item_<?= $item_id ?>.png";
    link.click();
}
</script>

<?php require 'footer.php'; ?>
