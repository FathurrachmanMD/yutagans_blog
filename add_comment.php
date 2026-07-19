<?php
require 'config/auth.php';
wajibLogin(); // Kunci fungsi ini: Minimal harus login sebagai Reader atau Admin
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $post_id = $_POST['post_id'];
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];

    // Validasi agar komentar tidak kosong
    if (!empty($content)) {
        // Secara default, status komentar 'approved'. 
        // (Jika Anda ingin memoderasi komentar terlebih dahulu, ubah 'approved' menjadi 'pending' di SQL ini)
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, content, status) VALUES (?, ?, ?, 'approved')");
        
        if ($stmt->execute([$post_id, $user_id, $content])) {
            // Berhasil, kembalikan ke halaman artikel
            header("Location: post.php?id=" . $post_id);
            exit();
        } else {
            echo "Terjadi kesalahan saat menyimpan komentar.";
        }
    } else {
        echo "Komentar tidak boleh kosong.";
    }
} else {
    header("Location: index.php");
    exit();
}
?>