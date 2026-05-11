<?php
$host = 'localhost';
$db = 'members_system';      // ✅ Define the database name
$user = 'root';
$pass = '';                 // Leave empty if no password on local XAMPP
$charset = 'utf8mb4';       // ✅ Define the charset

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $conn = new PDO($dsn, $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
