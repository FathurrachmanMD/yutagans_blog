<?php
require 'auth.php';
wajibLogin();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    // Update data di database
    $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
    
    if ($stmt->execute([$title, $content, $id])) {
        // Redirect kembali ke halaman utama jika sukses
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal mengupdate artikel.";
    }
} else {
    header("Location: index.php");
    exit();
}
?>