?variant="standard" id="62841"}
```php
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

if ($claim_id <= 0 ||
    !in_array($action, ['approved', 'rejected'], true)) {
    exit('Invalid request.');
}

try {
    $conn->begin_transaction();

    // Get claim details
    $stmt = $conn->prepare(
        "SELECT item_id, status
         FROM claims
         WHERE id = ?
         FOR UPDATE"
    );

    $stmt->bind_param("i", $claim_id);
    $stmt->execute();

    $claim = $stmt->get_result()->fetch_assoc();

    if (!$claim || $claim['status'] !== 'pending') {
        throw new Exception('Claim is not pending.');
    }

    $item_id = (int)$claim['item_id'];

    if ($action === 'approved') {

        // Check another approved claim
        $stmt = $conn->prepare(
            "SELECT id FROM claims
             WHERE item_id = ?
             AND status = 'approved'
             LIMIT 1"
        );

        $stmt->bind_param("i", $item_id);
        $stmt->execute();

        if ($stmt->get_result()->fetch_assoc()) {
            throw new Exception('Another claim is already approved.');
        }

        // Get item details
        $stmt = $conn->prepare(
            "SELECT id, title, user_id, status
             FROM items
             WHERE id = ?
             FOR UPDATE"
        );

        $stmt->bind_param("i", $item_id);
        $stmt->execute();

        $item = $stmt->get_result()->fetch_assoc();

        if (!$item) {
            throw new Exception('Item not found.');
        }

        if ($item['status'] === 'returned') {
            throw new Exception('Item is already returned.');
        }
    }

    // Update claim status
    $stmt = $conn->prepare(
        "UPDATE claims
         SET status = ?
         WHERE id = ? AND status = 'pending'"
    );

    $stmt->bind_param("si", $action, $claim_id);
    $stmt->execute();

    if ($action === 'approved') {

        // Update item status
        $stmt = $conn->prepare(
            "UPDATE items
             SET status = 'returned'
             WHERE id = ?"
        );

        $stmt->bind_param("i", $item_id);
        $stmt->execute();

        // Create automatic return notification
        $message = "Your lost item " . $item['title'] .
                   " has been successfully returned.";

        $stmt = $conn->prepare(
            "INSERT INTO return_notifications
             (item_id, message, is_read, created_at)
             VALUES (?, ?, 0, NOW())"
        );

        $stmt->bind_param("is", $item_id, $message);
        $stmt->execute();
    }

    $conn->commit();

    set_flash('Claim ' . $action . ' successfully!');
    redirect('admin_claims.php');

} catch (Throwable $e) {

    $conn->rollback();

    set_flash($e->getMessage(), 'error');
    redirect('admin_claims.php');
}
```