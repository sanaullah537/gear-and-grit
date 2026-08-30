<?php
$authRedirect = '../login.php';
require_once '../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT image FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if ($service) {
    if ($service['image'] && file_exists('../../uploads/' . $service['image'])) {
        unlink('../../uploads/' . $service['image']);
    }
    $del = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $del->execute([$id]);
}

header('Location: list.php?deleted=1');
exit;
