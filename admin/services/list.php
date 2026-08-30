<?php
$authRedirect = '../login.php';
require_once '../includes/auth.php';

$pageTitle = 'Manage Services';
$adminRoot = '../';
$adminAssetPath = '../../';

$services = $pdo->query("SELECT s.*, c.name AS category_name FROM services s
                          LEFT JOIN categories c ON s.category_id = c.id
                          ORDER BY s.created_at DESC")->fetchAll();

include '../includes/admin_header.php';
?>

<div class="admin-topbar">
  <h2 style="font-family:var(--display);text-transform:uppercase;">Services / Products</h2>
  <a href="add.php" class="btn btn-primary btn-small">+ Add Service</a>
</div>

<?php if (!empty($_GET['deleted'])): ?>
  <div class="alert alert-success">Service deleted successfully.</div>
<?php endif; ?>
<?php if (!empty($_GET['saved'])): ?>
  <div class="alert alert-success">Service saved successfully.</div>
<?php endif; ?>

<div class="admin-card">
  <?php if ($services): ?>
    <table>
      <thead>
        <tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($services as $s): ?>
          <tr>
            <td>
              <?php if ($s['image']): ?>
                <img class="thumb" src="../../uploads/<?= htmlspecialchars($s['image']) ?>" alt="">
              <?php else: ?>
                <div class="thumb"></div>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($s['name']) ?></td>
            <td><?= htmlspecialchars($s['category_name'] ?? '—') ?></td>
            <td>$<?= number_format($s['price'], 2) ?></td>
            <td class="table-actions">
              <a href="edit.php?id=<?= $s['id'] ?>">Edit</a>
              <a href="delete.php?id=<?= $s['id'] ?>" class="confirm-delete" style="color:#B23A2E;">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>No services yet. <a href="add.php">Add your first one</a>.</p>
  <?php endif; ?>
</div>

<?php include '../includes/admin_footer.php'; ?>
