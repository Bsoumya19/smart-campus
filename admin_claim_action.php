<?php
require_once 'config.php';
require_once 'functions.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin_claims.php');
}

verify_csrf();

$claim_id = (int)($_POST['claim_id'] ?? 0);
$action = $_POST['action'] ?? '';

if ($claim_id <= 0 || !in_array($action, ['approved', 'rejected'], true)) {
    exit('Invalid request.');
}

try {
    $conn->begin_transaction();

    $stmt = $conn->prepare("SELECT item_id, status FROM claims WHERE id = ? FOR UPDATE");
    $stmt->bind_param("i", $claim_id);
    $stmt->execute();
    $claim = $stmt->get_result()->fetch_assoc();

    if (!$claim || $claim['status'] !== 'pending') {
        throw new Exception('Claim is not pending.');
    }

    $item_id = (int)$claim['item_id'];

    if ($action === 'approved') {
        $stmt = $conn->prepare("SELECT id FROM claims WHERE item_id = ? AND status = 'approved' LIMIT 1");
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            throw new Exception('Another claim is already approved.');
        }

        $otp = (string)random_int(1000, 9999);
        $stmt = $conn->prepare("UPDATE claims SET status = 'approved', handover_otp = ? WHERE id = ?");
        $stmt->bind_param("si", $otp, $claim_id);
        $stmt->execute();

        // OTP Admin ko nahi dikhega — sirf student ke dashboard par jayega
        set_flash('✅ Claim Approved! 4-digit OTP generated & sent privately to the student.');
    } else {
        $stmt = $conn->prepare("UPDATE claims SET status = 'rejected' WHERE id = ?");
        $stmt->bind_param("i", $claim_id);
        $stmt->execute();

        set_flash('Claim rejected.');
    }

    $conn->commit();
    redirect('admin_claims.php');

} catch (Throwable $e) {
    $conn->rollback();
    set_flash($e->getMessage(), 'error');
    redirect('admin_claims.php');
}



