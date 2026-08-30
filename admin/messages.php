<?php
require_once 'includes/auth.php';

$pageTitle = 'Contact Messages';
$adminRoot = '';
$adminAssetPath = '../';

$messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();

include 'includes/admin_header.php';
?>

<div class="admin-topbar">
  <h2 style="font-family:var(--display);text-transform:uppercase;">Contact Messages</h2>
</div>

<div class="admin-card">
  <?php if ($messages): ?>
    <table>
      <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Message</th><th>Received</th></tr></thead>
      <tbody>
        <?php foreach ($messages as $m): ?>
          <tr>
            <td><?= htmlspecialchars($m['name']) ?></td>
            <td><?= htmlspecialchars($m['email']) ?></td>
            <td><?= htmlspecialchars($m['phone'] ?: '—') ?></td>
            <td style="max-width:320px;"><?= nl2br(htmlspecialchars($m['message'])) ?></td>
            <td><?= date('M j, Y g:ia', strtotime($m['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>No messages received yet.</p>
  <?php endif; ?>
</div>

<?php include 'includes/admin_footer.php'; ?>
