<?php
require_once 'config.php';
require_once 'functions.php';

$activeCount = (int)$conn->query("SELECT COUNT(*) AS c FROM items WHERE status = 'active' AND approval_status = 'approved'")->fetch_assoc()['c'];
$returnedCount = (int)$conn->query("SELECT COUNT(*) AS c FROM items WHERE status = 'returned'")->fetch_assoc()['c'];
$userCount = (int)$conn->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'];

$recent = $conn->query(
    "SELECT id, title, item_type, category, location, event_date, image_name 
     FROM items 
     WHERE status = 'active' AND approval_status = 'approved' 
     ORDER BY created_at DESC LIMIT 3"
);

$page_title = 'Smart Campus Lost & Found';
require 'header.php';
?>
<section class="hero">
  <div>
    <p class="eyebrow">A safer, smarter campus community</p>
    <h1>Lost something?<br><span>Let’s find it together.</span></h1>
    <p class="hero-copy">Report lost belongings, share found items and send claim requests through one campus platform.</p>
    <div class="actions">
      <a class="btn" href="<?= is_logged_in() ? 'report.php?type=lost' : 'login.php' ?>">Report a Lost Item</a>
      <a class="btn secondary" href="items.php">Browse Items</a>
    </div>
  </div>
  <div class="hero-card">
    <div class="hero-icon">🔎</div>
    <h3>One campus. One place.</h3>
    <p>Search reports, view item details and connect through a controlled claim process.</p>
  </div>
</section>

<div class="grid three stats">
  <div class="stat">
    <span>Active Campus Reports</span>
    <strong><?= $activeCount ?></strong>
  </div>
  <div class="stat">
    <span>Items Safely Reunited</span>
    <strong><?= $returnedCount ?></strong>
  </div>
  <div class="stat">
    <span>Registered Campus Members</span>
    <strong><?= $userCount ?></strong>
  </div>
</div>

<?php if ($recent && $recent->num_rows > 0): ?>
<section class="section">
  <div class="section-heading">
    <div><p class="eyebrow">Recent activity</p><h2>Latest reported items</h2></div>
    <a href="items.php">View all items →</a>
  </div>
  <div class="grid three">
    <?php while ($item = $recent->fetch_assoc()): ?>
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
</section>
<?php endif; ?>

<section class="section">
  <div class="section-heading"><div><p class="eyebrow">How it works</p><h2>Three simple steps</h2></div></div>
  <div class="grid three">
    <article class="card"><div class="step">01</div><h3>Report</h3><p>Submit the details of an item you lost or found.</p></article>
    <article class="card"><div class="step">02</div><h3>Search</h3><p>Browse active reports and filter by category or keyword.</p></article>
    <article class="card"><div class="step">03</div><h3>Claim</h3><p>Verify ownership with a secret question and pick up via 4-digit OTP.</p></article>
  </div>
</section>
<?php require 'footer.php'; ?>



