<?php
session_start();
require 'config/db.php';

// 1. Ambil artikel terbaru untuk MAIN CONTENT (Hanya yang berstatus published)
$stmt = $pdo->query("SELECT * FROM posts WHERE status = 'published' ORDER BY created_at DESC");
$posts = $stmt->fetchAll();

// 2. Ambil artikel terpopuler (berdasarkan views) untuk SIDEBAR (Ambil 4 teratas)
$stmtPop = $pdo->query("SELECT * FROM posts WHERE status = 'published' ORDER BY views DESC LIMIT 4");
$popularPosts = $stmtPop->fetchAll();

// 3. Ambil semua data Tags untuk SIDEBAR
$stmtTags = $pdo->query("SELECT * FROM tags ORDER BY name ASC");
$allTags = $stmtTags->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Optimasi SEO Default -->
    <meta name="description" content="Kumpulan tutorial dan artikel pemrograman terbaik.">
    <title>Beranda - Blog Developer</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .card-img-top { height: 350px; object-fit: cover; }
        .hover-title:hover { color: #0d6efd !important; transition: 0.2s; }
        body { background-color: #f4f6f9; }
    </style>
</head>
<body>

<!-- ================= 1. HEADER DENGAN NAVIGATION ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-controller me-2"></i>YutaGans Blog</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Letakkan ini di dalam <div class="collapse navbar-collapse" id="navbarNav"> di index.php -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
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
    <div class="row">
        
        <!-- ================= 2. MAIN CONTENT ================= -->
        <div class="col-lg-8 mb-4">
            <h4 class="fw-bold mb-4 border-bottom pb-2 border-primary border-3 d-inline-block">Artikel Terbaru</h4>
            
            <?php foreach ($posts as $post): ?>
                <?php 
                    // Mencari thumbnail dari konten (seperti logika sebelumnya)
                    preg_match('/<img.+src=[\'"](?P<src>.+?)[\'"].*>/i', $post['content'], $image);
                    $thumbnail = isset($image['src']) ? $image['src'] : 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800&q=80';
                    
                    // Membuat cuplikan teks
                    $plainText = strip_tags($post['content']);
                    $cuplikan = substr($plainText, 0, 180) . (strlen($plainText) > 180 ? '...' : '');
                ?>
                
                <div class="card shadow-sm mb-5 border-0 rounded-4 overflow-hidden">
                    <a href="post.php?id=<?= $post['id'] ?>">
                        <img src="<?= $thumbnail ?>" class="card-img-top" alt="Cover Image" loading="lazy">
                    </a>
                    <div class="card-body p-4">
                        <h2 class="card-title fw-bold mb-2">
                            <a href="post.php?id=<?= $post['id'] ?>" class="text-decoration-none text-dark hover-title">
                                <?= htmlspecialchars($post['title']) ?>
                            </a>
                        </h2>
                        
                        <!-- Meta Info (Tanggal & Views) -->
                        <div class="d-flex text-muted mb-3 small gap-3">
                            <span><i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($post['created_at'])) ?></span>
                            <span><i class="bi bi-eye"></i> <?= $post['views'] ?? 0 ?> Views</span>
                        </div>
                        
                        <p class="card-text text-secondary mb-4"><?= $cuplikan ?></p>
                        <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-outline-primary fw-bold">Baca Selengkapnya <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <?php if (empty($posts)): ?>
                <div class="alert alert-info py-4 text-center">
                    <i class="bi bi-info-circle display-4 d-block mb-3"></i>
                    Belum ada artikel yang dipublikasikan.
                </div>
            <?php endif; ?>
        </div>

        <!-- ================= 3. SIDEBAR ================= -->
        <div class="col-lg-4">
            
            <!-- Sidebar Widget: Call to Action (Newsletter) -->
            <div class="card shadow-sm border-0 mb-4 bg-primary text-white rounded-4">
                <div class="card-body text-center p-4">
                    <i class="bi bi-envelope-paper display-4 mb-3 d-block"></i>
                    <h5 class="fw-bold">Berlangganan Newsletter</h5>
                    <p class="small text-light mb-4">Dapatkan artikel eksklusif dan tips terbaru langsung ke email Anda!</p>
                    <form action="subscribe.php" method="POST">
                        <input type="email" name="email" class="form-control mb-3 text-center" placeholder="Masukkan Email Anda" required>
                        <button type="submit" class="btn btn-light w-100 fw-bold text-primary">Berlangganan Sekarang</button>
                    </form>
                </div>
            </div>

            <!-- Sidebar Widget: Highlighted / Popular Content -->
            <div class="card shadow-sm border-0 mb-4 rounded-4">
                <div class="card-header bg-white fw-bold py-3 border-bottom border-2">
                    <i class="bi bi-star-fill text-warning me-2"></i> Artikel Terpopuler
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush rounded-bottom-4">
                        <?php foreach ($popularPosts as $pop): ?>
                        <li class="list-group-item px-4 py-3">
                            <a href="post.php?id=<?= $pop['id'] ?>" class="text-decoration-none text-dark fw-bold d-block mb-1 hover-title">
                                <?= htmlspecialchars($pop['title']) ?>
                            </a>
                            <small class="text-muted"><i class="bi bi-eye"></i> Dibaca <?= $pop['views'] ?> kali</small>
                        </li>
                        <?php endforeach; ?>
                        <?php if(empty($popularPosts)) echo "<li class='list-group-item text-muted'>Belum ada data.</li>"; ?>
                    </ul>
                </div>
            </div>

            <!-- Sidebar Widget: Kategori (Tags) -->
            <div class="card shadow-sm border-0 mb-4 rounded-4">
                <div class="card-header bg-white fw-bold py-3 border-bottom border-2">
                    <i class="bi bi-tags-fill text-primary me-2"></i> Kategori Topik
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($allTags as $tag): ?>
                            <a href="category.php?slug=<?= $tag['slug'] ?>" class="badge bg-secondary text-decoration-none p-2 fs-6 fw-normal">
                                <?= htmlspecialchars($tag['name']) ?>
                            </a>
                        <?php endforeach; ?>
                        <?php if(empty($allTags)) echo "<small class='text-muted'>Belum ada kategori.</small>"; ?>
                    </div>
                </div>
            </div>

            <!-- Sidebar Widget: Socials -->
            <div class="card shadow-sm border-0 mb-4 rounded-4">
                <div class="card-header bg-white fw-bold py-3 border-bottom border-2">
                    <i class="bi bi-share-fill text-success me-2"></i> Ikuti Kami
                </div>
                <div class="card-body d-flex gap-2 justify-content-center p-4">
                    <a href="#" class="btn btn-outline-primary btn-lg rounded-circle"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-info btn-lg rounded-circle"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="btn btn-outline-danger btn-lg rounded-circle"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-outline-dark btn-lg rounded-circle"><i class="bi bi-github"></i></a>
                </div>
            </div>

        </div> <!-- End Sidebar -->
        
    </div>
</div>

<!-- ================= 4. FOOTER ================= -->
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>