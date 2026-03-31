<?php
$host = "127.0.1.16";
$dbname = "login_db";
$user = "root";  // OSPanel default user
$pass = "";      // OSPanel default parol

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ulanishda xatolik: " . $e->getMessage());
}
?>