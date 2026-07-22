<?php
require 'config/db.php';
$msg = '';
$msgType = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    
    // Cek apakah email terdaftar di sistem
    $stmt = $pdo->prepare("SELECT id, username FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Buat token acak (64 karakter)
        $token = bin2hex(random_bytes(32));
        // Atur waktu kadaluarsa token (1 jam dari sekarang)
        $expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));

        // Simpan token ke database
        $update = $pdo->prepare("UPDATE users SET reset_token = ?, token_expiry = ? WHERE email = ?");
        $update->execute([$token, $expiry, $email]);

        // URL untuk reset password
        $reset_link = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=" . $token;

        // Kirim email (Gunakan fungsi mail() bawaan PHP)
        $subject = "Permintaan Reset Password - Blog Developer";
        $message = "Halo " . $user['username'] . ",\n\n";
        $message .= "Kami menerima permintaan reset password untuk akun Anda.\n";
        $message .= "Klik tautan di bawah ini untuk mengatur ulang password Anda:\n\n";
        $message .= $reset_link . "\n\n";
        $message .= "Tautan ini hanya berlaku selama 1 jam.\n";
        $headers = "From: noreply@blogdeveloper.com";

        if (mail($email, $subject, $message, $headers)) {
            $msg = "Tautan reset password telah dikirim ke email Anda.";
            $msgType = "success";
        } else {
            // Catatan: Di localhost (XAMPP), fungsi mail() sering gagal jika belum dikonfigurasi.
            // Untuk percobaan di lokal, kita tampilkan saja linknya di layar.
            $msg = "Server gagal mengirim email. (Mode Lokal) <br> Link Reset: <a href='$reset_link'>Klik di sini</a>";
            $msgType = "warning";
        }
    } else {
        $msg = "Alamat email tidak ditemukan di sistem kami.";
        $msgType = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <h3 class="fw-bold mb-3">Lupa Password?</h3>
                <p class="text-muted small mb-4">Masukkan alamat email yang terdaftar, kami akan mengirimkan tautan untuk mengatur ulang password Anda.</p>
                
                <?php if ($msg): ?>
                    <div class="alert alert-<?= $msgType ?>"><?= $msg ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Alamat Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Kirim Link Reset</button>
                    <div class="text-center mt-3">
                        <a href="login.php" class="text-decoration-none small text-secondary">← Kembali ke Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>