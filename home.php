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

<style>
  /* Interactive Mouse Spotlight & 3D Tilt Enhancements for home.php */
  .spotlight-card {
    position: relative;
    overflow: hidden;
    transform-style: preserve-3d;
    will-change: transform;
  }
  .spotlight-card::after {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(
      380px circle at var(--mx, 50%) var(--my, 50%),
      rgba(56, 189, 248, 0.22),
      rgba(168, 85, 247, 0.08) 40%,
      transparent 75%
    );
    opacity: 0;
    transition: opacity 0.25s ease;
    pointer-events: none;
  }
  .spotlight-card:hover::after {
    opacity: 1;
  }
  .live-dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #22c55e;
    box-shadow: 0 0 10px #22c55e;
    margin-right: 6px;
    animation: pulseDot 1.6s infinite;
  }
  @keyframes pulseDot {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.45); opacity: 0.55; }
  }
  .quick-bar {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 18px;
  }
  .mini-chip {
    background: rgba(255, 255, 255, 0.07);
    border: 1px solid rgba(255, 255, 255, 0.14);
    color: #e2e8f0;
    font-size: 12.5px;
    font-weight: 600;
    padding: 6px 13px;
    border-radius: 999px;
  }
</style>

<!-- BENTO GRID DASHBOARD HERO -->
<section class="bento-grid">
  <div class="bento-box bento-hero spotlight-card">
    <span class="eyebrow"><span class="live-dot"></span> AI-Powered Campus Recovery Portal</span>
    <h1>Lost something?<br><span>Let’s find it together.</span></h1>
    <p class="hero-copy">Report lost belongings, generate printable Smart QR tags, and verify ownership securely with 4-digit OTP handover.</p>
    <div class="actions">
      <a class="btn" href="<?= is_logged_in() ? 'report.php?type=lost' : 'login.php' ?>">+ Report Lost Item</a>
      <a class="btn secondary" href="<?= is_logged_in() ? 'report.php?type=found' : 'login.php' ?>">+ Report Found Item</a>
      <a class="btn secondary" href="items.php">Browse Board →</a>
    </div>
    <div class="quick-bar">
      <span class="mini-chip">⚡ Instant AI Similarity Scoring</span>
      <span class="mini-chip">📱 Printable QR Tags</span>
      <span class="mini-chip">🔒 4-Digit OTP Pickup</span>
    </div>
  </div>

  <div class="bento-box bento-stat highlight spotlight-card">
    <span class="label">🔥 Active Reports</span>
    <strong class="counter" data-target="<?= $activeCount ?>">0</strong>
    <small class="muted">Live on campus board</small>
  </div>

  <div class="bento-box bento-stat spotlight-card">
    <span class="label">✅ Safely Reunited</span>
    <strong class="counter" data-target="<?= $returnedCount ?>">0</strong>
    <small class="muted">Verified OTP handovers</small>
  </div>

  <div class="bento-box bento-feature spotlight-card">
    <div class="bento-icon">🧠</div>
    <div>
      <h3>Smart AI Match Engine</h3>
      <p class="muted">Compares lost &amp; found items by title, campus zone, and date to send instant match alerts.</p>
    </div>
  </div>

  <div class="bento-box bento-feature spotlight-card">
    <div class="bento-icon">🔐</div>
    <div>
      <h3>Secret Question &amp; OTP Security</h3>
      <p class="muted">Stops fake claims using owner challenge questions and 4-digit pickup verification.</p>
    </div>
  </div>
</section>

<!-- LATEST REPORTED ITEMS WITH AI BADGES & 3D SPOTLIGHT -->
<?php if ($recent && $recent->num_rows > 0): ?>
<section class="section">
  <div class="section-heading">
    <div>
      <p class="eyebrow">Real-Time Campus Feed</p>
      <h2>Latest reported items</h2>
    </div>
    <a href="items.php">View all items →</a>
  </div>
  <div class="grid three">
    <?php while ($item = $recent->fetch_assoc()): ?>
      <a class="item-card spotlight-card" href="item.php?id=<?= (int)$item['id'] ?>">
        <?php if ($item['image_name']): ?>
          <img src="<?= str_starts_with($item['image_name'], 'data:') ? e($item['image_name']) : 'uploads/' . e($item['image_name']) ?>" alt="Item photo">
        <?php else: ?>
          <div class="image-placeholder">No photo</div>
        <?php endif; ?>
        <div class="item-content">
          <div class="badge-row">
            <span class="badge <?= e($item['item_type']) ?>"><?= e(strtoupper($item['item_type'])) ?></span>
            <span class="ai-pill">✦ AI Indexed</span>
          </div>
          <h3><?= e($item['title']) ?></h3>
          <p><?= e($item['category']) ?> · <?= e($item['location']) ?></p>
          <small>📅 <?= e($item['event_date']) ?> · <?= $userCount ?> Campus Members</small>
        </div>
      </a>
    <?php endwhile; ?>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="section-heading">
    <div>
      <p class="eyebrow">How it works</p>
      <h2>Three simple steps</h2>
    </div>
  </div>
  <div class="grid three">
    <article class="card spotlight-card">
      <div class="step">STEP 01</div>
      <h3>Report &amp; QR Tag</h3>
      <p>Submit item details with a photo and generate a printable Smart QR tag.</p>
    </article>
    <article class="card spotlight-card">
      <div class="step">STEP 02</div>
      <h3>AI Smart Match</h3>
      <p>Our matching engine calculates similarity scores and alerts the owner automatically.</p>
    </article>
    <article class="card spotlight-card">
      <div class="step">STEP 03</div>
      <h3>Secure OTP Claim</h3>
      <p>Answer the secret challenge question and complete pickup with a 4-digit OTP.</p>
    </article>
  </div>
</section>

<script>
// Live Mouse-Tracking Spotlight + Subtle 3D Card Tilt
document.querySelectorAll('.spotlight-card').forEach(function(card) {
  card.addEventListener('mousemove', function(e) {
    var rect = card.getBoundingClientRect();
    var x = e.clientX - rect.left;
    var y = e.clientY - rect.top;
    card.style.setProperty('--mx', x + 'px');
    card.style.setProperty('--my', y + 'px');

    var rotateY = ((x / rect.width) - 0.5) * 6;
    var rotateX = (0.5 - (y / rect.height)) * 6;
    card.style.transform = 'perspective(900px) rotateX(' + rotateX.toFixed(2) + 'deg) rotateY(' + rotateY.toFixed(2) + 'deg) translateY(-5px)';
  });
  card.addEventListener('mouseleave', function() {
    card.style.transform = '';
  });
});

// Smooth Number Counter Animation for Stats
document.querySelectorAll('.counter').forEach(function(el) {
  var target = parseInt(el.getAttribute('data-target') || '0', 10);
  if (target <= 0) { el.textContent = '0'; return; }
  var current = 0;
  var step = Math.max(1, Math.ceil(target / 25));
  var timer = setInterval(function() {
    current += step;
    if (current >= target) {
      el.textContent = target;
      clearInterval(timer);
    } else {
      el.textContent = current;
    }
  }, 35);
});
</script>

<?php require 'footer.php'; ?>




