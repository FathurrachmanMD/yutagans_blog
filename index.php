<?php
session_start();
require 'db.php';

// Ambil semua artikel dari terbaru ke terlama
$stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Saya</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- QuillJS Core CSS (diperlukan agar styling bawaan Quill seperti blockquote atau list tampil rapi di tampilan baca) -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.core.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">YutaGans</a>
        <div class="ms-auto">
            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                <span class="text-light me-3">Halo, <?= htmlspecialchars($_SESSION['admin_username']) ?>!</span>
                <a href="create.php" class="btn btn-primary btn-sm me-2">Tulis Artikel</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-light btn-sm">Login Admin</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container">
    <h1 class="mb-4">Artikel Terbaru</h1>
    
    <div class="row">
        <?php foreach ($posts as $post): ?>
            <div class="col-md-6 col-lg-4 mb-4"> <!-- Ubah ukuran kolom agar terlihat seperti grid/kartu -->
    <div class="card shadow-sm h-100">
        
        <?php 
            // 1. CARI GAMBAR PERTAMA DI KONTEN
            // Gunakan regex untuk mencari tag <img src="...">
            preg_match('/<img.+src=[\'"](?P<src>.+?)[\'"].*>/i', $post['content'], $image);
            
            // Jika ada gambar, ambil URL-nya. Jika tidak, gunakan gambar default/kosong
            $thumbnail = isset($image['src']) ? $image['src'] : 'https://via.placeholder.com/600x400?text=No+Image';
        ?>
        
        <!-- Tampilkan Gambar Thumbnail -->
        <img src="<?= $thumbnail ?>" class="card-img-top" alt="Thumbnail" style="height: 200px; object-fit: cover;">
        
        <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($post['title']) ?></h5>
            <h6 class="card-subtitle mb-3 text-muted" style="font-size: 0.85rem;">
                <?= date('d M Y', strtotime($post['created_at'])) ?>
            </h6>
            
            <?php 
                // 2. BUAT CUPLIKAN TEKS
                $plainText = strip_tags($post['content']); // Hapus semua tag HTML
                $cuplikan = substr($plainText, 0, 100);    // Ambil 100 huruf saja
                if (strlen($plainText) > 100) $cuplikan .= '...';
            ?>
            
            <p class="card-text text-secondary mb-4"><?= $cuplikan ?></p>

            <!-- Tombol ditaruh di bagian bawah kartu menggunakan mt-auto (Margin Top Auto) -->
            <div class="mt-auto">
                <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-primary btn-sm w-100 mb-2">Baca Selengkapnya</a>

                <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                    <div class="d-flex gap-2">
                        <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-warning btn-sm w-50">Edit</a>
                        <a href="delete.php?id=<?= $post['id'] ?>" class="btn btn-danger btn-sm w-50" onclick="return confirm('Hapus artikel ini?');">Hapus</a>
                    </div>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>
        <?php endforeach; ?>
        
        <?php if (empty($posts)): ?>
            <div class="alert alert-info">Belum ada artikel yang ditulis.</div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>