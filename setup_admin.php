<?php
/**
 * RUN THIS FILE ONCE in your browser (e.g. http://localhost/gear-and-grit/setup_admin.php)
 * right after importing database.sql. It creates the default admin login:
 *      username: admin
 *      password: admin123
 * DELETE THIS FILE after running it once — leaving it on a live server is a security risk.
 */

require_once 'config/db.php';

$username = 'admin';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

// Avoid creating a duplicate if it already exists
$check = $pdo->prepare("SELECT id FROM admin_users WHERE username = ?");
$check->execute([$username]);

if ($check->fetch()) {
    echo "Admin user '$username' already exists. Nothing to do. You can delete this file now.";
} else {
    $stmt = $pdo->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $hash]);
    echo "Admin user created successfully!<br>";
    echo "Username: <b>$username</b><br>";
    echo "Password: <b>$password</b><br><br>";
    echo "<strong>Please delete setup_admin.php now.</strong>";
}
