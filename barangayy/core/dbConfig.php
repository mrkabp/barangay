<?php
// core/dbConfig.php
// Connects to the database and starts the session.
// Every page loads this file (through models.php).

session_start();

$host   = "localhost";
$dbname = "barangay_db";
$dbUser = "root";     // default XAMPP user
$dbPass = "";         // default XAMPP password is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
