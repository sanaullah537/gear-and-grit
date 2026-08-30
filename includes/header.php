<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — Gear & Grit' : 'Gear & Grit Bicycle Repair' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Work+Sans:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= isset($basePath) ? $basePath : '' ?>css/style.css">
</head>
<body>

<header class="site-header">
  <div class="wrap header-inner">
    <a href="<?= isset($basePath) ? $basePath : '' ?>index.php" class="brand">
      <span class="brand-mark">⚙</span>
      <span class="brand-text">GEAR<em>&</em>GRIT</span>
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
    <nav class="site-nav" id="siteNav">
      <a href="<?= isset($basePath) ? $basePath : '' ?>index.php">Home</a>
      <a href="<?= isset($basePath) ? $basePath : '' ?>about.php">About</a>
      <a href="<?= isset($basePath) ? $basePath : '' ?>services.php">Services</a>
      <a href="<?= isset($basePath) ? $basePath : '' ?>contact.php">Contact</a>
    </nav>
  </div>
</header>
