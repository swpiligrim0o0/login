<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial; text-align:center; padding-top:100px; background:#f4f4f4; }
        .box { background:white; width:300px; margin:auto; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
        input { width:90%; padding:10px; margin:5px 0; }
        button { padding:10px 20px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Login</h2>

    <form action="check.php" method="POST">
        <input type="text" name="username" placeholder="Username"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button type="submit">Kirish</button>
    </form>

    <br>
    <a href="register.php">Ro‘yxatdan o‘tish</a>
</div>

</body>
</html>