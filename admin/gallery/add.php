<?php
$authRedirect = '../login.php';
require_once '../includes/auth.php';

$pageTitle = 'Add Gallery Photo';
$adminRoot = '../';
$adminAssetPath = '../../';

$services = $pdo->query("SELECT * FROM services ORDER BY name")->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $caption    = trim($_POST['caption'] ?? '');
    $service_id = $_POST['service_id'] ?: null;
    $imageName  = null;

    if (empty($_FILES['image']['name'])) {
        $errors[] = 'Please choose a photo to upload.';
    } else {
        $file = $_FILES['image'];
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'There was an error uploading the image.';
        } elseif (!in_array($ext, $allowed)) {
            $errors[] = 'Image must be a JPG, PNG, WEBP, or GIF file.';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Image must be smaller than 5MB.';
        } else {
            $imageName = 'gallery_' . uniqid() . '.' . $ext;
            if (!move_uploaded_file($file['tmp_name'], '../../uploads/' . $imageName)) {
                $errors[] = 'Failed to save the uploaded image.';
                $imageName = null;
            }
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO gallery (service_id, caption, image) VALUES (?, ?, ?)");
        $stmt->execute([$service_id, $caption, $imageName]);
        header('Location: list.php?saved=1');
        exit;
    }
}

include '../includes/admin_header.php';
?>

<div class="admin-topbar">
  <h2 style="font-family:var(--display);text-transform:uppercase;">Add Gallery Photo</h2>
  <a href="list.php" class="btn btn-outline btn-small" style="color:var(--charcoal);border-color:var(--charcoal);">← Back to List</a>
</div>

<?php if ($errors): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="admin-card">
  <form method="POST" enctype="multipart/form-data">
    <label for="imageInput">Photo *</label>
    <input type="file" id="imageInput" name="image" accept="image/*" required>
    <img id="imagePreview" style="display:none;margin-top:12px;max-width:200px;border-radius:4px;">

    <label for="caption">Caption</label>
    <input type="text" id="caption" name="caption" value="<?= htmlspecialchars($_POST['caption'] ?? '') ?>" placeholder="e.g. Full tune-up in progress">

    <label for="service_id">Link to a Service (optional)</label>
    <select id="service_id" name="service_id">
      <option value="">— None —</option>
      <?php foreach ($services as $s): ?>
        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
      <?php endforeach; ?>
    </select>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Upload Photo</button>
    </div>
  </form>
</div>

<?php include '../includes/admin_footer.php'; ?>
