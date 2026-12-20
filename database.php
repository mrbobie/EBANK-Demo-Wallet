<?php
// EBANK demo: local database connection and shared security helpers.
session_start();

$host = "localhost";
$dbname = "ebank";
$dbuser = "root";
$dbpass = ""; // Default XAMPP MySQL password is usually blank.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbuser,
        $dbpass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    exit("Database connection failed. Check that XAMPP MySQL is running and ebank.sql was imported.");
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function require_login() {
    if (empty($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}

function verify_csrf() {
    $token = $_POST["csrf_token"] ?? "";
    if (!hash_equals($_SESSION["csrf_token"] ?? "", $token)) {
        http_response_code(403);
        exit("Invalid request. Please go back and try again.");
    }
}

function peso($amount) {
    return "₱" . number_format((float)$amount, 2);
}
?>