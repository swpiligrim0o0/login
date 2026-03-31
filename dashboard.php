<?php
session_start();
include "config.php";
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
$search = $_GET['search'] ?? '';
if (!empty($search)) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
}

$users = $stmt->fetchAll();

if (isset($_POST['add'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $hashed]);
        header("Location: dashboard.php");
        exit();
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET username=?, password=? WHERE id=?");
        $stmt->execute([$username, $hashed, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username=? WHERE id=?");
        $stmt->execute([$username, $id]);
    }
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Admin Panel</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Admin Dashboard</a>
        <div class="d-flex">
            <span class="navbar-text me-3">Xush kelibsiz, <?php echo htmlspecialchars($_SESSION['user']); ?></span>
            <a class="btn btn-danger" href="logout.php" onclick="return confirm('Siz rostdan ham chiqmoqchimisiz?')">Chiqish</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <!-- Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form class="row g-2" method="GET">
                <div class="col-md-8">
                    <input type="text" class="form-control" name="search" placeholder="Username bo'yicha qidirish" value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">🔍</button>
                    <a href="dashboard.php" class="btn btn-secondary">Barchasini ko‘rsatish</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Add user -->
    <div class="card mb-4">
        <div class="card-header">Foydalanuvchi qo‘shish</div>
        <div class="card-body">
            <form class="row g-2" method="POST">
                <div class="col-md-5">
                    <input type="text" class="form-control" name="username" placeholder="Username" required>
                </div>
                <div class="col-md-5">
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="add" class="btn btn-success w-100">➕</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Users table -->
    <div class="card">
        <div class="card-header">Foydalanuvchilar ro‘yxati</div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <form method="POST" class="d-flex align-items-center">
                            <td><?php echo $user['id']; ?><input type="hidden" name="id" value="<?php echo $user['id']; ?>"></td>
                            <td><input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($user['username']); ?>"></td>
                            <td class="d-flex gap-2">
                                <input type="password" class="form-control" name="password" placeholder="New password">
                                <button type="submit" name="update" class="btn btn-warning">✏️</button>
                                <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-danger" onclick="return confirm('Rostdan o‘chirilsinmi?')">🗑️</a>
                            </td>
                        </form>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>