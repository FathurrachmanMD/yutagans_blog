<?php
require 'config/db.php';
$msg = '';

// Jika tidak ada token di URL, tendang kembali ke halaman login
if (!isset($_GET['token'])) {
    header("Location: login.php");
    exit();
}

$token = $_GET['token'];

// Cek apakah token valid dan belum kadaluarsa
$stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ? AND token_expiry > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    die("<div style='font-family:sans-serif; text-align:center; margin-top:50px;'><h3>Tautan Tidak Valid atau Sudah Kadaluarsa.</h3><a href='forgot_password.php'>Coba minta tautan baru.</a></div>");
}

// Proses form saat password baru disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $msg = "Password dan Konfirmasi Password tidak cocok!";
    } elseif (strlen($new_password) < 6) {
        $msg = "Password minimal 6 karakter.";
    } else {
        // Enkripsi password baru
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Update password di database dan bersihkan token agar tidak bisa dipakai lagi
        $update = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, token_expiry = NULL WHERE id = ?");
        $update->execute([$hashed_password, $user['id']]);

        // Arahkan ke login dengan pesan sukses
        header("Location: login.php?success=Password berhasil diubah. Silakan login.");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Atur Ulang Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <h3 class="fw-bold mb-4 text-center">Buat Password Baru</h3>
                
                <?php if ($msg): ?>
                    <div class="alert alert-danger py-2"><?= $msg ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Password Baru</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Ulangi Password Baru</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold">Simpan Password Baru</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>