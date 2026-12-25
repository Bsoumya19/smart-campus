<?php
require_once 'config.php';
require_once 'functions.php';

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

<div class="page-heading">
    <div>
        <p class="eyebrow">Campus item board</p>
        <h1>Browse reports</h1>
        <p class="muted">Search active lost and found item reports.</p>
    </div>
    <?php if (is_logged_in()): ?>
        <a class="btn" href="report.php">+ Report Item</a>
    <?php endif; ?>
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
        <a class="item-card" href="item.php?id=<?= (int)$item['id'] ?>">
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
    <?php endwhile; ?>
</div>

<?php if ($items->num_rows === 0): ?>
    <div class="empty">No matching active reports found.</div>
<?php endif; ?>

<?php require 'footer.php'; ?>




