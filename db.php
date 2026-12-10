<?php
/*
 * Database connection file
 * Change the values below if your MySQL username/password is different.
 */
$host = "localhost";
$dbname = "blood_bank_db";
$username = "root";
$password = ""; // XAMPP default is an empty password

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed. Please check PHP/db.php settings and import database.sql. Error: " . htmlspecialchars($e->getMessage()));
}
