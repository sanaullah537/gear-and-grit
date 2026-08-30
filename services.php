<?php
require_once 'config/db.php';
$pageTitle = 'Services';

$stmt = $pdo->query("SELECT s.*, c.name AS category_name FROM services s
                      LEFT JOIN categories c ON s.category_id = c.id
                      ORDER BY c.name, s.name");
$services = $stmt->fetchAll();

include 'includes/header.php';
?>

<section class="hero" style="padding:64px 0;">
  <div class="wrap" style="grid-template-columns:1fr;">
    <span class="eyebrow">Full Price List</span>
    <h1>Services &amp; Products</h1>
    <p class="lead">Straightforward pricing, no surprises at pickup. Not sure what you need? <a href="contact.php" style="color:var(--orange);text-decoration:underline;">Ask us</a> and we'll point you the right way.</p>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="ticket-grid">
      <?php if ($services): foreach ($services as $s): ?>
        <div class="ticket">
          <div class="ticket-head">
            <span class="ticket-no">WO-<?= str_pad($s['id'], 4, '0', STR_PAD_LEFT) ?></span>
            <span class="ticket-stamp"><?= htmlspecialchars($s['category_name'] ?? 'General') ?></span>
          </div>
          <?php if (!empty($s['image'])): ?>
            <img src="uploads/<?= htmlspecialchars($s['image']) ?>" alt="<?= htmlspecialchars($s['name']) ?>">
          <?php endif; ?>
          <h3><?= htmlspecialchars($s['name']) ?></h3>
          <p class="desc"><?= htmlspecialchars($s['description']) ?></p>
          <div class="ticket-price">
            <span>$<?= number_format($s['price'], 2) ?></span>
            <small>Estimate</small>
          </div>
        </div>
      <?php endforeach; else: ?>
        <p>No services listed yet.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
