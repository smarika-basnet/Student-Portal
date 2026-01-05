<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "herald_db";

// $server = "localhost";
// $username = "np03cs4a240123";  // your server DB username
// $password = "rgV79FcYtX"; // your server DB password
// $database = "np03cs4a240123";   // the same DB you just used

try {
    $pdo = new PDO(
        "mysql:host=$server;dbname=$database;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
