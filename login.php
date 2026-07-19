<?php
require 'config/auth.php';
require 'config/db.php';

// Jika sudah login, arahkan sesuai rolenya
if (isset($_SESSION['user_logged_in'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: index.php"); // Nanti ini akan kita ubah ke dashboard.php di Tahap 3
    } else {
        header("Location: index.php");
    }
    exit();
}

$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cari user di tabel yang baru (tabel users)
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Set session
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role']; // Ini yang membedakan admin & reader
        
        // Arahkan berdasarkan role
        if ($user['role'] === 'admin') {
            header("Location: admin/dashboard.php"); // Sementara ke index, nanti ke dashboard
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Blog Developer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h3 class="card-title text-center mb-4">Login</h3>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger py-2"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    <div class="text-center mt-3">
                        <small>Belum punya akun? <a href="register.php">Daftar di sini</a></small><br>
                        <small><a href="index.php" class="text-decoration-none text-muted">← Kembali ke Blog</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>