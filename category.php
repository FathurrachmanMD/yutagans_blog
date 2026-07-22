<?php
session_start();
require 'config/db.php';

// Cek apakah ada slug kategori yang dikirim di URL
if (!isset($_GET['slug'])) {
    header("Location: index.php");
    exit();
}

$slug = $_GET['slug'];

// 1. Ambil informasi tag saat ini
$stmtTag = $pdo->prepare("SELECT * FROM tags WHERE slug = ?");
$stmtTag->execute([$slug]);
$currentTag = $stmtTag->fetch();

if (!$currentTag) {
    die("Kategori tidak ditemukan.");
}

// 2. Ambil artikel yang memiliki tag ini
$stmtPosts = $pdo->prepare("
    SELECT p.* 
    FROM posts p 
    JOIN post_tags pt ON p.id = pt.post_id 
    WHERE pt.tag_id = ? AND p.status = 'published' 
    ORDER BY p.created_at DESC
");
$stmtPosts->execute([$currentTag['id']]);
$posts = $stmtPosts->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kategori: <?= htmlspecialchars($currentTag['name']) ?> - Blog Developer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<!-- Panggil Navbar (Sama seperti di index.php) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-controller me-2"></i>YutaGans Blog</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Letakkan ini di dalam <div class="collapse navbar-collapse" id="navbarNav"> di index.php -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">Tentang Kami</a></li>
            </ul>

            <!-- FORM PENCARIAN -->
            <form class="d-flex ms-lg-3 me-lg-4 mb-2 mb-lg-0" action="search.php" method="GET">
                <input class="form-control me-2 bg-light border-0" type="search" name="q" placeholder="Cari artikel..." required>
                <button class="btn btn-outline-light" type="submit"><i class="bi bi-search"></i></button>
            </form>

            <div class="d-flex align-items-center">
                <!-- Logika Tombol Login Sesuai Role -->
                <?php if (isset($_SESSION['user_logged_in'])): ?>
                    <span class="text-light me-3 small">Halo, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</span>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <a href="admin/dashboard.php" class="btn btn-light btn-sm me-2 fw-bold">Dashboard Admin</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light btn-sm me-2">Login</a>
                    <a href="register.php" class="btn btn-light btn-sm fw-bold">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4 border-bottom pb-3">
                <h3 class="fw-bold"><i class="bi bi-tags text-primary"></i> Artikel dengan Topik: <?= htmlspecialchars($currentTag['name']) ?></h3>
                <p class="text-muted">Menampilkan <?= count($posts) ?> artikel.</p>
            </div>

            <?php if (count($posts) > 0): ?>
                <?php foreach ($posts as $post): ?>
                    <div class="card shadow-sm mb-4 border-0 rounded-4">
                        <div class="card-body p-4">
                            <h4 class="card-title fw-bold">
                                <a href="post.php?id=<?= $post['id'] ?>" class="text-decoration-none text-dark"><?= htmlspecialchars($post['title']) ?></a>
                            </h4>
                            <div class="d-flex text-muted mb-3 small gap-3">
                                <span><i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($post['created_at'])) ?></span>
                            </div>
                            <?php 
                                $plainText = strip_tags($post['content']);
                                echo "<p class='text-secondary'>" . substr($plainText, 0, 150) . "...</p>";
                            ?>
                            <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-outline-primary btn-sm mt-2">Baca Selengkapnya</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info">Belum ada artikel untuk kategori ini.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
<footer class="bg-dark text-white pt-5 pb-4 mt-5 border-top border-5 border-primary">
    <div class="container text-center">
        <h5 class="fw-bold mb-3"><i class="bi bi-code-square me-2"></i>YutaGans Blog</h5>
        <p class="text-secondary mb-4">Website terbaik untuk mendapatkan info seputar dunia game.</p>
        
        <div class="d-flex justify-content-center gap-3 mb-4">
            <a href="privacy.php" class="text-secondary text-decoration-none hover-title">Privacy Policy</a>
            <span class="text-secondary">|</span>
            <a href="disclaimer.php" class="text-secondary text-decoration-none hover-title">Disclaimer</a>
        </div>
        
        <p class="mb-0 text-secondary small">© <?= date('Y') ?> YutaGans. All rights reserved.</p>
    </div>
</footer>

</body>
</html>