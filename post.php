<?php
session_start();
require 'db.php';

// Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

// Jika artikel tidak ada di database
if (!$post) {
    die("Artikel tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title']) ?> - Blog Developer</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- QuillJS Core CSS untuk format tulisan -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.core.css" rel="stylesheet">
    <style>
    /* Membuat semua gambar di dalam konten QuillJS menjadi responsif */
    .ql-editor img {
        max-width: 100%;
        height: auto;
        border-radius: 8px; /* Opsional: membuat sudut gambar agak membulat */
        margin-bottom: 1rem;
    }
</style>
</head>
<body class="bg-light">

<!-- Navbar Sederhana -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Blog Developer</a>
    </div>
</nav>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <!-- Judul & Tanggal -->
                    <h1 class="card-title fw-bold mb-3"><?= htmlspecialchars($post['title']) ?></h1>
                    <p class="text-muted mb-4">
                        Diterbitkan pada <?= date('d M Y, H:i', strtotime($post['created_at'])) ?>
                    </p>
                    
                    <hr class="mb-4">

                    <!-- Konten Lengkap Artikel -->
                    <div class="ql-editor p-0 mb-5">
                        <?= $post['content'] ?>
                    </div>

                    <hr>
                    
                    <!-- Tombol Navigasi -->
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="index.php" class="btn btn-secondary">← Kembali ke Beranda</a>
                        
                        <!-- Tombol Edit Khusus Admin di dalam halaman baca -->
                        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                            <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-warning">Edit Artikel Ini</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>