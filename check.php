<?php
session_start();
include "config.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!empty($username) && !empty($password)) {

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        echo "❌ Login yoki parol noto‘g‘ri! <a href='login.php'>Qaytadan urin</a>";
    }

} else {
    echo "❗ Ma’lumot kiriting! <a href='login.php'>Qaytadan urin</a>";
}
?>