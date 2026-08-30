<?php
$authRedirect = '../login.php';
require_once '../includes/auth.php';

$pageTitle = 'Add Service';
$adminRoot = '../';
$adminAssetPath = '../../';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $category_id = $_POST['category_id'] ?: null;
    $description = trim($_POST['description'] ?? '');
    $price       = $_POST['price'] ?? 0;
    $imageName   = null;

    if ($name === '') $errors[] = 'Name is required.';
    if (!is_numeric($price) || $price < 0) $errors[] = 'Price must be a valid positive number.';

    // ---- Image upload handling ----
    if (!empty($_FILES['image']['name'])) {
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
            $imageName = 'service_' . uniqid() . '.' . $ext;
            $destination = '../../uploads/' . $imageName;
            if (!move_uploaded_file($file['tmp_name'], $destination)) {
                $errors[] = 'Failed to save the uploaded image.';
                $imageName = null;
            }
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO services (category_id, name, description, price, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$category_id, $name, $description, $price, $imageName]);
        header('Location: list.php?saved=1');
        exit;
    }
}

include '../includes/admin_header.php';
?>

<div class="admin-topbar">
  <h2 style="font-family:var(--display);text-transform:uppercase;">Add Service</h2>
  <a href="list.php" class="btn btn-outline btn-small" style="color:var(--charcoal);border-color:var(--charcoal);">← Back to List</a>
</div>

<?php if ($errors): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="admin-card">
  <form method="POST" enctype="multipart/form-data">
    <label for="name">Service / Product Name *</label>
    <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>

    <label for="category_id">Category</label>
    <select id="category_id" name="category_id">
      <option value="">— None —</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="description">Description</label>
    <textarea id="description" name="description"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>

    <label for="price">Price (USD) *</label>
    <input type="number" id="price" name="price" min="0" step="0.01" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required>

    <label for="imageInput">Photo</label>
    <input type="file" id="imageInput" name="image" accept="image/*">
    <img id="imagePreview" style="display:none;margin-top:12px;max-width:200px;border-radius:4px;">

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Save Service</button>
    </div>
  </form>
</div>

<?php include '../includes/admin_footer.php'; ?>
