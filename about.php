<?php
require_once 'config/db.php';
$pageTitle = 'About';

$gallery = $pdo->query("SELECT * FROM gallery ORDER BY uploaded_at DESC LIMIT 6")->fetchAll();

include 'includes/header.php';
?>

<section class="hero" style="padding:64px 0;">
  <div class="wrap" style="grid-template-columns:1fr;">
    <div>
      <span class="eyebrow">Our Story</span>
      <h1>Built in a garage.<br>Still runs like one.</h1>
      <p class="lead">Gear &amp; Grit opened in 2014 when our founder, a former bike messenger, got tired of shops that made customers feel dumb for asking questions. We do things differently: clear pricing, real explanations, and work you can trust.</p>
    </div>
  </div>
</section>

<section>
  <div class="wrap grid-3">
    <div class="info-card">
      <h3>Our Mission</h3>
      <p>Keep Riverbend riding — safely, affordably, and without the upsell games some shops play.</p>
    </div>
    <div class="info-card">
      <h3>Our Approach</h3>
      <p>Every repair starts with a real diagnosis, not a guess. We show you the worn part before we replace it.</p>
    </div>
    <div class="info-card">
      <h3>Our Team</h3>
      <p>Three full-time mechanics with a combined 30 years of wrench time, plus a very good shop dog named Torque.</p>
    </div>
  </div>
</section>

<section class="section-alt">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow">Recent Work</span>
      <h2>From the Shop Floor</h2>
    </div>
    <div class="gallery-grid">
      <?php if ($gallery): foreach ($gallery as $g): ?>
        <figure>
          <img src="uploads/<?= htmlspecialchars($g['image']) ?>" alt="<?= htmlspecialchars($g['caption'] ?: 'Shop work photo') ?>">
          <?php if ($g['caption']): ?><figcaption><?= htmlspecialchars($g['caption']) ?></figcaption><?php endif; ?>
        </figure>
      <?php endforeach; else: ?>
        <p>No gallery photos yet — check back soon.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
