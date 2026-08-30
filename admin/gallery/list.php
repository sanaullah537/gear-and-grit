<?php
$authRedirect = '../login.php';
require_once '../includes/auth.php';

$pageTitle = 'Manage Gallery';
$adminRoot = '../';
$adminAssetPath = '../../';

$photos = $pdo->query("SELECT g.*, s.name AS service_name FROM gallery g
                        LEFT JOIN services s ON g.service_id = s.id
                        ORDER BY g.uploaded_at DESC")->fetchAll();

include '../includes/admin_header.php';
?>

<div class="admin-topbar">
  <h2 style="font-family:var(--display);text-transform:uppercase;">Gallery</h2>
  <a href="add.php" class="btn btn-primary btn-small">+ Add Photo</a>
</div>

<?php if (!empty($_GET['deleted'])): ?><div class="alert alert-success">Photo deleted.</div><?php endif; ?>
<?php if (!empty($_GET['saved'])): ?><div class="alert alert-success">Photo added.</div><?php endif; ?>

<div class="admin-card">
  <?php if ($photos): ?>
    <table>
      <thead><tr><th>Image</th><th>Caption</th><th>Linked Service</th><th>Uploaded</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($photos as $g): ?>
          <tr>
            <td><img class="thumb" src="../../uploads/<?= htmlspecialchars($g['image']) ?>" alt=""></td>
            <td><?= htmlspecialchars($g['caption'] ?: '—') ?></td>
            <td><?= htmlspecialchars($g['service_name'] ?? '—') ?></td>
            <td><?= date('M j, Y', strtotime($g['uploaded_at'])) ?></td>
            <td class="table-actions">
              <a href="delete.php?id=<?= $g['id'] ?>" class="confirm-delete" style="color:#B23A2E;">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>No gallery photos yet. <a href="add.php">Add your first one</a>.</p>
  <?php endif; ?>
</div>

<?php include '../includes/admin_footer.php'; ?>
