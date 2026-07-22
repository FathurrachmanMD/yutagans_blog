<?php
session_start();
require 'config/db.php'; // Sesuaikan jalur jika Anda sudah memindahkannya ke folder config

// Konfigurasi reCAPTCHA (GANTI DENGAN KUNCI ANDA DARI GOOGLE)
$recaptcha_secret = '6LfdL14tAAAAAG7zwQ93q6karsCWQFS0lUXSmuVT'; 
$recaptcha_site_key = '6LfdL14tAAAAABYXV9E1mwpPQsdZcRP9hRaRHMYW';

if (isset($_SESSION['user_logged_in'])) {
    header("Location: index.php");
    exit();
}

$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
$success = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $recaptcha_response = $_POST['g-recaptcha-response'];

    // 1. Verifikasi reCAPTCHA ke server Google
    $verify_url = "https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$recaptcha_response}";
    $response_data = json_decode(file_get_contents($verify_url));

    if (!$response_data->success) {
        $error = "Silakan centang kotak reCAPTCHA (I'm not a robot).";
    } else {
        // 2. Jika reCAPTCHA sukses, lanjut verifikasi User
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];
            
            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Blog Developer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Script Google reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h3 class="card-title text-center fw-bold mb-4">Login Akun</h3>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger py-2"><?= $error ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success py-2"><?= $success ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <label class="form-label fw-bold">Password</label>
                                <!-- Link Lupa Password -->
                                <a href="forgot_password.php" class="text-decoration-none small">Lupa Password?</a>
                            </div>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        
                        <!-- Widget reCAPTCHA -->
                        <div class="mb-3 d-flex justify-content-center">
                            <div class="g-recaptcha" data-sitekey="<?= $recaptcha_site_key ?>"></div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Masuk</button>
                    </form>
                    
                    <div class="text-center mt-4 pt-3 border-top">
                        <small class="text-muted">Belum punya akun? <a href="register.php" class="text-decoration-none fw-bold">Daftar di sini</a></small><br>
                        <small><a href="index.php" class="text-decoration-none text-secondary">← Kembali ke Beranda</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>