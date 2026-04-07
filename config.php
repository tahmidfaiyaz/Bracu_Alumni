<?php
session_start();

$host = "localhost";
$dbname = "bracu_alumni";
$dbuser = "root";
$dbpass = ""; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                   $dbuser, $dbpass,
                   [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    die("Database connection failed");
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
function currentUserId() {
    return $_SESSION['user_id'] ?? null;
}
function currentUserType() {
    return $_SESSION['user_type'] ?? null;
}
?>
