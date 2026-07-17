<?php
require 'auth.php';
wajibLogin();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];

    // Simpan ke database
    $stmt = $pdo->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
    
    if ($stmt->execute([$title, $content])) {
        // Redirect kembali ke halaman utama jika sukses
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal menyimpan artikel.";
    }
}
?>