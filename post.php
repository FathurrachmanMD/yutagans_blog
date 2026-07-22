<?php
session_start();
require 'config/db.php'; // Pastikan jalur ini benar

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Tambah views
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$id]);

// Ambil data artikel
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ? AND status = 'published'");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die("Artikel tidak ditemukan!");
}

// Optimasi Gambar: Sisipkan atribut loading="lazy" ke semua tag <img> di dalam konten
$optimized_content = str_replace('<img ', '<img loading="lazy" ', $post['content']);

// Ambil data Tags untuk artikel ini
$stmtTags = $pdo->prepare("SELECT t.id, t.name, t.slug FROM tags t JOIN post_tags pt ON t.id = pt.tag_id WHERE pt.post_id = ?");
$stmtTags->execute([$id]);
$tags = $stmtTags->fetchAll();

// Logika Artikel Terkait (Related Posts)
$relatedPosts = [];
if (!empty($tags)) {
    // Ambil ID tag dari array $tags
    $tagIds = array_column($tags, 'id');
    // Buat placeholder (?,?,?) sesuai jumlah tag
    $inPlaceholders = str_repeat('?,', count($tagIds) - 1) . '?';
    
    // Cari artikel (selain artikel ini) yang memiliki tag yang sama
    $stmtRel = $pdo->prepare("
        SELECT DISTINCT p.* FROM posts p 
        JOIN post_tags pt ON p.id = pt.post_id 
        WHERE pt.tag_id IN ($inPlaceholders) AND p.id != ? AND p.status = 'published' 
        ORDER BY p.created_at DESC LIMIT 3
    ");
    
    $params = $tagIds;
    $params[] = $id; // Masukkan ID artikel saat ini ke parameter terakhir (untuk p.id != ?)
    $stmtRel->execute($params);
    $relatedPosts = $stmtRel->fetchAll();
}

// Ambil komentar
$stmtComments = $pdo->prepare("SELECT c.*, u.username, u.role FROM comments c JOIN users u ON c.user_id = u.id WHERE c.post_id = ? AND c.status = 'approved' ORDER BY c.created_at DESC");
$stmtComments->execute([$id]);
$comments = $stmtComments->fetchAll();

// Persiapan URL untuk tombol Share Sosial Media
$current_url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$encoded_url = urlencode($current_url);
$encoded_title = urlencode($post['title']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($post['meta_desc'] ?? 'Baca artikel menarik ini.') ?>">
    <!-- Meta tag untuk Preview Media Sosial -->
    <meta property="og:title" content="<?= htmlspecialchars($post['title']) ?>">
    <meta property="og:url" content="<?= $current_url ?>">
    <meta property="og:type" content="article">
    <title><?= htmlspecialchars($post['title']) ?> - YutaGans Blog</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.quilljs.com/1.3.6/quill.core.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .ql-editor img { max-width: 100%; height: auto; border-radius: 8px; margin-bottom: 1rem; }
        .comment-box { background-color: #f8f9fa; border-radius: 8px; padding: 15px; margin-bottom: 15px; border-left: 4px solid #0d6efd; }
        .comment-admin { border-left: 4px solid #dc3545; background-color: #fff5f5; }
        .share-btn { transition: transform 0.2s; }
        .share-btn:hover { transform: scale(1.1); }
    </style>
</head>
<body class="bg-light">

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

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-md-5">
                    
                    <h1 class="card-title fw-bold mb-3"><?= htmlspecialchars($post['title']) ?></h1>
                    <div class="d-flex text-muted mb-4 gap-3">
                        <span><i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($post['created_at'])) ?></span>
                        <span><i class="bi bi-eye"></i> <?= $post['views'] ?? 0 ?> Views</span>
                    </div>

                    <?php if (count($tags) > 0): ?>
                        <div class="mb-4">
                            <i class="bi bi-tags-fill text-primary"></i> 
                            <?php foreach ($tags as $tag): ?>
                                <a href="category.php?slug=<?= $tag['slug'] ?>" class="badge bg-secondary text-decoration-none me-1"><?= htmlspecialchars($tag['name']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <hr class="mb-4">

                    <!-- Konten Lengkap Artikel (Sudah mendukung Lazy Load) -->
                    <div class="ql-editor p-0 mb-5">
                        <?= $optimized_content ?>
                    </div>

                    <hr>

                    <!-- ================= TOMBOL SHARE ================= -->
                    <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">

                        <a href="index.php" class="btn btn-outline-secondary fw-bold"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>

                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold me-2">Bagikan:</span>
                            <!-- WhatsApp -->
                            <a href="https://api.whatsapp.com/send?text=<?= $encoded_title ?>%20<?= $encoded_url ?>" target="_blank" class="btn btn-success rounded-circle share-btn"><i class="bi bi-whatsapp"></i></a>
                            <!-- Twitter / X -->
                            <a href="https://twitter.com/intent/tweet?text=<?= $encoded_title ?>&url=<?= $encoded_url ?>" target="_blank" class="btn btn-dark rounded-circle share-btn"><i class="bi bi-instagram"></i></a>
                            <!-- Facebook -->
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $encoded_url ?>" target="_blank" class="btn btn-primary rounded-circle share-btn"><i class="bi bi-facebook"></i></a>
                            <!-- LinkedIn -->
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?= $encoded_url ?>&title=<?= $encoded_title ?>" target="_blank" class="btn btn-info text-white rounded-circle share-btn"><i class="bi bi-twitter"></i></a>
                        </div>
                        
                        <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_role'] === 'admin'): ?>
                            <a href="admin/edit.php?id=<?= $post['id'] ?>" class="btn btn-warning"><i class="bi bi-pencil-square"></i> Edit</a>
                        <?php endif; ?>
                    </div>

                    <!-- ================= ARTIKEL TERKAIT ================= -->
                    <?php if (count($relatedPosts) > 0): ?>
                        <div class="bg-light p-4 rounded-4 mb-5">
                            <h5 class="fw-bold mb-3"><i class="bi bi-journal-text text-primary"></i> Artikel Terkait</h5>
                            <div class="row">
                                <?php foreach ($relatedPosts as $relPost): ?>
                                    <div class="col-md-4 mb-3 mb-md-0">
                                        <div class="card h-100 border-0 shadow-sm">
                                            <div class="card-body p-3">
                                                <h6 class="fw-bold mb-2" style="font-size:0.95rem;">
                                                    <a href="post.php?id=<?= $relPost['id'] ?>" class="text-dark text-decoration-none hover-title"><?= htmlspecialchars($relPost['title']) ?></a>
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- ================= BAGIAN KOMENTAR ================= -->
                    <h4 class="fw-bold mb-4"><i class="bi bi-chat-dots"></i> Komentar (<?= count($comments) ?>)</h4>

                    <!-- Form Tambah Komentar (Hanya untuk user yang login) -->
                    <?php if (isset($_SESSION['user_logged_in'])): ?>
                        <div class="card bg-white border mb-5">
                            <div class="card-body">
                                <h6 class="mb-3">Tinggalkan Komentar sebagai <span class="text-primary fw-bold"><?= htmlspecialchars($_SESSION['username']) ?></span></h6>
                                <form action="add_comment.php" method="POST">
                                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                                    <div class="mb-3">
                                        <textarea class="form-control" name="content" rows="3" placeholder="Tulis komentar Anda di sini..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm fw-bold">Kirim Komentar</button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info mb-5">
                            Silakan <a href="login.php" class="alert-link">Login</a> atau <a href="register.php" class="alert-link">Daftar</a> untuk meninggalkan komentar.
                        </div>
                    <?php endif; ?>

                    <!-- Daftar Komentar -->
                    <div class="comments-list">
                        <?php if (count($comments) > 0): ?>
                            <?php foreach ($comments as $comment): 
                                // Beri warna berbeda jika yang komen adalah admin
                                $isAdmin = ($comment['role'] === 'admin') ? 'comment-admin' : '';
                            ?>
                                <div class="comment-box <?= $isAdmin ?>">
                                    <div class="d-flex justify-content-between mb-2">
                                        <strong class="<?= $comment['role'] === 'admin' ? 'text-danger' : 'text-dark' ?>">
                                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($comment['username']) ?> 
                                            <?php if($comment['role'] === 'admin') echo '<span class="badge bg-danger ms-1" style="font-size:0.7em;">Admin</span>'; ?>
                                        </strong>
                                        <small class="text-muted"><?= date('d M Y, H:i', strtotime($comment['created_at'])) ?></small>
                                    </div>
                                    <p class="mb-0 text-break"><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted fst-italic">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                        <?php endif; ?>
                    </div>
                    <!-- ================= AKHIR BAGIAN KOMENTAR ================= -->

                </div>
            </div>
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