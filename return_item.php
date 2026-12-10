<?php
require_once 'config.php';
require_once 'functions.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request.');
}

verify_csrf();

$item_id = (int)($_POST['item_id'] ?? 0);

if ($item_id <= 0) {
    exit('Invalid item ID.');
}

try {
    $conn->begin_transaction();

    // Check approved claim
    $stmt = $conn->prepare(
        "SELECT id FROM claims
         WHERE item_id = ?
         AND status = 'approved'
         LIMIT 1"
    );

    $stmt->bind_param("i", $item_id);
    $stmt->execute();

    if (!$stmt->get_result()->fetch_assoc()) {
        throw new Exception('No approved claim found.');
    }

    // Deactivate QR code
    $stmt = $conn->prepare(
        "UPDATE qr_codes
         SET is_active = 0
         WHERE item_id = ? AND is_active = 1"
    );

    $stmt->bind_param("i", $item_id);
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        throw new Exception('QR is already inactive or unavailable.');
    }

    // Save return notification
    $message = "Your item has been marked as returned successfully.";

    $stmt = $conn->prepare(
        "INSERT INTO return_notifications
         (item_id, message)
         VALUES (?, ?)"
    );

    $stmt->bind_param("is", $item_id, $message);
    $stmt->execute();

    $conn->commit();

    set_flash('Item returned successfully. QR deactivated!');

    redirect('admin_claims.php');

} catch (Throwable $e) {

    $conn->rollback();

    set_flash($e->getMessage(), 'error');

    redirect('admin_claims.php');
}
?>