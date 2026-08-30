<?php
require_once 'config/db.php';
$pageTitle = 'Home';

// Pull up to 3 featured services for the homepage
$stmt = $pdo->query("SELECT s.*, c.name AS category_name FROM services s
                      LEFT JOIN categories c ON s.category_id = c.id
                      ORDER BY s.created_at DESC LIMIT 3");
$featured = $stmt->fetchAll();

include 'includes/header.php';
?>

<section class="hero">
  <div class="wrap">
    <div>
      <span class="eyebrow">Riverbend's Neighborhood Bike Shop Since 2014</span>
      <h1>We fix bikes.<br><span>Properly. Honestly. Fast.</span></h1>
      <p class="lead">From a five-minute flat fix to a ground-up custom build, Gear &amp; Grit treats every bike like it's ours. Walk-ins welcome, estimates always free.</p>
      <div class="hero-actions">
        <a href="services.php" class="btn btn-primary">View Services</a>
        <a href="contact.php" class="btn btn-outline">Book a Repair</a>
      </div>
    </div>
    <svg class="gauge" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Illustration of a bicycle gear cassette">
      <circle cx="100" cy="100" r="92" fill="none" stroke="#3D5A73" stroke-width="2"/>
      <circle cx="100" cy="100" r="70" fill="none" stroke="#8B9199" stroke-width="1"/>
      <circle cx="100" cy="100" r="18" fill="#E8622C"/>
      <g stroke="#F5F3EE" stroke-width="6" stroke-linecap="round">
        <line x1="100" y1="24" x2="100" y2="44"/>
        <line x1="100" y1="156" x2="100" y2="176"/>
        <line x1="24" y1="100" x2="44" y2="100"/>
        <line x1="156" y1="100" x2="176" y2="100"/>
        <line x1="46" y1="46" x2="60" y2="60"/>
        <line x1="140" y1="140" x2="154" y2="154"/>
        <line x1="154" y1="46" x2="140" y2="60"/>
        <line x1="60" y1="140" x2="46" y2="154"/>
      </g>
    </svg>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow">What We're Known For</span>
      <h2>Featured Services</h2>
    </div>
    <div class="ticket-grid">
      <?php if ($featured): foreach ($featured as $i => $s): ?>
        <div class="ticket">
          <div class="ticket-head">
            <span class="ticket-no">WO-<?= str_pad($s['id'], 4, '0', STR_PAD_LEFT) ?></span>
            <span class="ticket-stamp">Popular</span>
          </div>
          <?php if (!empty($s['image'])): ?>
            <img src="uploads/<?= htmlspecialchars($s['image']) ?>" alt="<?= htmlspecialchars($s['name']) ?>">
          <?php endif; ?>
          <h3><?= htmlspecialchars($s['name']) ?></h3>
          <p class="desc"><?= htmlspecialchars($s['description']) ?></p>
          <div class="ticket-price">
            <span>$<?= number_format($s['price'], 2) ?></span>
            <small><?= htmlspecialchars($s['category_name'] ?? 'General') ?></small>
          </div>
        </div>
      <?php endforeach; else: ?>
        <p>No services added yet. Check back soon — or log in to the admin panel to add some.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section-alt">
  <div class="wrap grid-3">
    <div class="info-card">
      <h3>Free Estimates</h3>
      <p>Bring your bike in and we'll give you a straight answer — no surprise charges at pickup.</p>
    </div>
    <div class="info-card">
      <h3>Same-Day Repairs</h3>
      <p>Most tune-ups and flat repairs are done the same day you drop off.</p>
    </div>
    <div class="info-card">
      <h3>All Bikes Welcome</h3>
      <p>Road, mountain, hybrid, e-bike, or the one that's been in your garage for a decade.</p>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
