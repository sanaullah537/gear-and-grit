<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — Admin' : 'Admin Panel' ?></title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Work+Sans:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $adminAssetPath ?? '../' ?>css/style.css">
</head>
<body class="admin-body">
<div class="admin-shell">
  <aside class="admin-sidebar">
    <div class="brand"><span class="brand-mark">⚙</span> <span class="brand-text">GEAR<em>&</em>GRIT</span></div>
    <nav>
      <a href="<?= $adminRoot ?? '' ?>dashboard.php">Dashboard</a>
      <a href="<?= $adminRoot ?? '' ?>services/list.php">Services</a>
      <a href="<?= $adminRoot ?? '' ?>gallery/list.php">Gallery</a>
      <a href="<?= $adminRoot ?? '' ?>messages.php">Contact Messages</a>
      <a href="<?= $adminRoot ?? '' ?>../index.php" target="_blank">View Live Site ↗</a>
      <a href="<?= $adminRoot ?? '' ?>logout.php">Log Out</a>
    </nav>
  </aside>
  <main class="admin-main">
