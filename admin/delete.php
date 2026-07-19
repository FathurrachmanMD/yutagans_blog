<?php
require '../config/auth.php';
wajibLogin(); // Kunci halaman, hanya admin yang bisa hapus
require '../config/db.php';

// Cek apakah ada ID yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus dari database
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    if ($stmt->execute([$id])) {
        // Redirect setelah berhasil hapus
        header("Location: ../index.php");
        exit();
    } else {
        echo "Gagal menghapus artikel.";
    }
} else {
    header("Location: ../index.php");
    exit();
}
?>