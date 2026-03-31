<?php
include "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {

        // username mavjudligini tekshirish
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);

        if ($check->rowCount() > 0) {
            $message = "❗ Bu username band!";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hashed]);

            $message = "✅ Ro‘yxatdan o‘tildi!";
        }

    } else {
        $message = "❗ Barcha maydonlarni to‘ldiring!";
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Ro‘yxatdan o‘tish</title>
    <style>
        body { font-family: Arial; text-align:center; padding-top:100px; background:#f4f4f4; }
        .box { background:white; width:300px; margin:auto; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
        input { width:90%; padding:10px; margin:5px 0; }
        button { padding:10px 20px; }
        .msg { margin-top:10px; color:green; }
    </style>
</head>
<body>

<div class="box">
    <h2>Ro‘yxatdan o‘tish</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button type="submit">Ro‘yxatdan o‘tish</button>
    </form>

    <div class="msg"><?php echo $message; ?></div>

    <br>
    <a href="login.php">Login sahifaga o‘tish</a>
</div>

</body>
</html>