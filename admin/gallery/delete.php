<?php
$authRedirect = '../login.php';
require_once '../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT image FROM gallery WHERE id = ?");
$stmt->execute([$id]);
$photo = $stmt->fetch();

if ($photo) {
    if ($photo['image'] && file_exists('../../uploads/' . $photo['image'])) {
        unlink('../../uploads/' . $photo['image']);
    }
    $del = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
    $del->execute([$id]);
}

header('Location: list.php?deleted=1');
exit;
