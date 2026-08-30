<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

// $authRedirect can be set by the including page if it lives in a subfolder
// (e.g. admin/services/list.php sets $authRedirect = '../login.php').
if (empty($_SESSION['admin_id'])) {
    header('Location: ' . ($authRedirect ?? 'login.php'));
    exit;
}
