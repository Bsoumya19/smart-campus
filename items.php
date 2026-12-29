<?php
require_once 'config.php';
require_once 'functions.php';

// --- ADMIN DELETE LOGIC ---
if (function_exists('is_admin') && is_admin()) {
    // 1. Delete Single Item
    if (isset($_GET['delete_id'])) {
        $del_id = (int)$_GET['delete_id'];

        $img_stmt = $conn->prepare('SELECT image_name FROM items WHERE id = ?');
        $img_stmt->bind_param('i', $del_id);
        $img_stmt->execute();
        if ($img_row = $img_stmt->get_result()->fetch_assoc()) {
            $img = $img_row['image_name'] ?? '';
            if ($img !== '' && !str_starts_with($img, 'data:') && file_exists('uploads/' . $img)) {
                @unlink('uploads/' . $img);
            }
        }

        $conn->query("DELETE FROM claims WHERE item_id = $del_id");
        $conn->query("DELETE FROM items WHERE id = $del_id");

        header('Location: items.php?msg=deleted');
        exit();
    }

    // 2. Delete ALL Registered Items
    if (isset($_POST['delete_all_items'])) {
        $files = glob('uploads/*');
        if ($files) {
            foreach ($files as $file) {
                if (is_file($file) && basename($file) !== '.gitkeep') {
                    @unlink($file);
                }
            }
        }

        $conn->query('SET FOREIGN_KEY_CHECKS = 0');
        $conn->query('TRUNCATE TABLE claims');
        $conn->query('TRUNCATE TABLE items');
        $conn->query('SET FOREIGN_KEY_CHECKS = 1');

        header('Location: items.php?msg=all_cleared');
        exit();
    }
}

$q = trim($_GET['q'] ?? '');
$type = $_GET['type'] ?? 'all';
$category = trim($_GET['category'] ?? '');

$sql = "SELECT i.id, i.title, i.item_type, i.category, i.location, i.event_date, i.image_name, i.created_at, u.name AS reporter 
        FROM items i 
        JOIN users u ON u.id = i.user_id 
        WHERE i.status = 'active' AND i.approval_status = 'approved'";

$params = [];
$types = '';

if ($q !== '') {
    $sql .= " AND (i.title LIKE ? OR i.description LIKE ? OR i.location LIKE ?)";
    $like = "%$q%";
    array_push($params, $like, $like, $like);
    $types .= 'sss';
}

if (in_array($type, ['lost', 'found'], true)) {
    $sql .= " AND i.item_type = ?";
    $params[] = $type;
    $types .= 's';
}

if ($category !== '') {
    $sql .= " AND i.category = ?";
    $params[] = $category;
    $types .= 's';
}

$sql .= ' ORDER BY i.created_at DESC';

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$items = $stmt->get_result();

$categories = ['Electronics', 'Books & Notes', 'ID Card', 'Keys', 'Wallet / Purse', 'Clothing', 'Accessories', 'Other'];
$page_title = 'Browse Items';
require 'header.php';
?>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'all_cleared'): ?>
    <div style="background:#d4edda; color:#155724; padding:12px 16px; border-radius:8px; margin-bottom:16px;">
        ✅ All registered items have been deleted successfully!
    </div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div style="background:#d4edda; color:#155724; padding:12px 16px; border-radius:8px; margin-bottom:16px;">
        ✅ Item deleted successfully!
    </div>
<?php endif; ?>

<div class="page-heading">
    <div>
        <p class="eyebrow">Campus item board</p>
        <h1>Browse reports</h1>
        <p class="muted">Search active lost and found item reports.</p>
    </div>
    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <?php if (function_exists('is_admin') && is_admin()): ?>
            <form method="POST" onsubmit="return confirm('⚠️ Are you sure you want to delete ALL registered items? This cannot be undone!');" style="margin:0;">
                <button type="submit" name="delete_all_items" class="btn" style="background:#dc3545; border-color:#dc3545; color:#fff;">
                    🗑️ Delete All Items
                </button>
            </form>
        <?php endif; ?>
        <?php if (is_logged_in()): ?>
            <a class="btn" href="report.php">+ Report Item</a>
        <?php endif; ?>
    </div>
</div>

<form class="filter-bar" method="get">
    <input name="q" placeholder="Search name, details or location" value="<?= e($q) ?>">
    <select name="type">
        <option value="all">All reports</option>
        <option value="lost" <?= $type === 'lost' ? 'selected' : '' ?>>Lost</option>
        <option value="found" <?= $type === 'found' ? 'selected' : '' ?>>Found</option>
    </select>
    <select name="category">
        <option value="">All categories</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn">Search</button>
</form>

<div class="grid three item-grid">
    <?php while ($item = $items->fetch_assoc()): ?>
        <div class="item-card" style="display:flex; flex-direction:column; justify-content:space-between;">
            <a href="item.php?id=<?= (int)$item['id'] ?>" style="text-decoration:none; color:inherit;">
                <?php if ($item['image_name']): ?>
                    <img src="<?= str_starts_with($item['image_name'], 'data:') ? e($item['image_name']) : 'uploads/' . e($item['image_name']) ?>" alt="Item photo">
                <?php else: ?>
                    <div class="image-placeholder">No photo</div>
                <?php endif; ?>
                <div class="item-content">
                    <span class="badge <?= e($item['item_type']) ?>"><?= e(strtoupper($item['item_type'])) ?></span>
                    <h3><?= e($item['title']) ?></h3>
                    <p><?= e($item['category']) ?> · <?= e($item['location']) ?></p>
                    <small><?= e($item['event_date']) ?></small>
                </div>
            </a>
            <?php if (function_exists('is_admin') && is_admin()): ?>
                <div style="padding: 0 16px 16px;">
                    <a href="items.php?delete_id=<?= (int)$item['id'] ?>"
                       onclick="return confirm('Delete this item?');"
                       style="display:inline-block; background:#dc3545; color:#fff; padding:6px 12px; border-radius:6px; font-size:13px; text-decoration:none;">
                        🗑️ Delete
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>

<?php if ($items->num_rows === 0): ?>
    <div class="empty">No matching active reports found.</div>
<?php endif; ?>

<?php require 'footer.php'; ?>





