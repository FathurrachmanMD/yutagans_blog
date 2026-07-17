<?php
require 'db.php';

$username = 'admin';
// Ubah 'rahasia123' dengan password yang Anda inginkan
$password = password_hash('rahasia123', PASSWORD_DEFAULT); 

$stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
if ($stmt->execute([$username, $password])) {
    echo "Akun admin berhasil dibuat! Username: admin | Password: rahasia123 <br>";
    echo "<a href='login.php'>Silakan Login</a>";
} else {
    echo "Gagal membuat akun.";
}
// PENTING: Hapus file setup_admin.php ini setelah dijalankan sekali!
?>