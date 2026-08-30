<?php
require_once 'includes/auth.php';

$pageTitle = 'Dashboard';
$adminRoot = '';
$adminAssetPath = '../';

$serviceCount = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$galleryCount = $pdo->query("SELECT COUNT(*) FROM gallery")->fetchColumn();
$messageCount = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
$categoryCount = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

$recentMessages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetchAll();

include 'includes/admin_header.php';
?>

<div class="admin-topbar">
  <div>
    <h2 style="font-family:var(--display);text-transform:uppercase;">Dashboard</h2>
    <p style="color:var(--grey);">Welcome back, <?= htmlspecialchars($_SESSION['admin_username']) ?>.</p>
  </div>
</div>

<div class="stat-grid">
  <div class="stat-box"><div class="num"><?= $serviceCount ?></div><div class="label">Services</div></div>
  <div class="stat-box"><div class="num"><?= $categoryCount ?></div><div class="label">Categories</div></div>
  <div class="stat-box"><div class="num"><?= $galleryCount ?></div><div class="label">Gallery Photos</div></div>
  <div class="stat-box"><div class="num"><?= $messageCount ?></div><div class="label">Contact Messages</div></div>
</div>

<div class="admin-card">
  <h3 style="margin-bottom:16px;">Recent Contact Messages</h3>
  <?php if ($recentMessages): ?>
    <table>
      <thead><tr><th>Name</th><th>Email</th><th>Message</th><th>Received</th></tr></thead>
      <tbody>
        <?php foreach ($recentMessages as $m): ?>
          <tr>
            <td><?= htmlspecialchars($m['name']) ?></td>
            <td><?= htmlspecialchars($m['email']) ?></td>
            <td><?= htmlspecialchars(mb_strimwidth($m['message'], 0, 60, '…')) ?></td>
            <td><?= date('M j, Y g:ia', strtotime($m['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p style="margin-top:14px;"><a href="messages.php">View all messages →</a></p>
  <?php else: ?>
    <p>No messages yet.</p>
  <?php endif; ?>
</div>

<?php include 'includes/admin_footer.php'; ?>
