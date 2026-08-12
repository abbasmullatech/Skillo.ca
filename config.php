<?php
// Start a session once. Sessions remember who is logged in.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// PDO database connection details. Change only these values if XAMPP is different.
$dsn = "mysql:host=127.0.0.1;dbname=skillo_ca;charset=utf8mb4";
$dbusername = "root";
$dbpassword = "";

try {
    $pdo = new PDO($dsn, $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    exit("Database connection failed. Please import Database/skillo.sql first.");
}

// This function makes database text safe before it is printed in HTML.
function e($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

// One-time message shown after a page redirects.
function set_message($message)
{
    $_SESSION["message"] = $message;
}

function show_message()
{
    if (isset($_SESSION["message"])) {
        echo '<p class="message">' . e($_SESSION["message"]) . '</p>';
        unset($_SESSION["message"]);
    }
}

function require_provider_login()
{
    if (!isset($_SESSION["provider_id"])) {
        header("Location: provider_login.php");
        exit;
    }
}

function require_admin_login()
{
    if (!isset($_SESSION["admin_id"])) {
        header("Location: admin_login.php");
        exit;
    }
}
