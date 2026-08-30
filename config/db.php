<?php
// ---------------------------------------------------------
// Database connection settings — edit these to match your
// local MySQL / XAMPP / WAMP setup.
// ---------------------------------------------------------
$host   = 'localhost';
$dbname = 'gear_and_grit';
$dbuser = 'root';
$dbpass = ''; // default XAMPP root password is empty

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
