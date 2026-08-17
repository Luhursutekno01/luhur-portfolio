<?php
session_start();

require_once "../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$email = trim($_POST["email"]);
$password = trim($_POST["password"]);

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user["password"])) {

    $_SESSION["admin_login"] = true;
    $_SESSION["admin_id"] = $user["id"];
    $_SESSION["admin_name"] = $user["nama"];
    $_SESSION["admin_email"] = $user["email"];

    header("Location: dashboard.php");
    exit;
}

$_SESSION["login_error"] = "Email atau Password salah.";

header("Location: index.php");
exit;