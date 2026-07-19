<?php
session_start();
require 'config/db.php';

// Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// 1. Tambah jumlah views (+1) setiap kali halaman ini dibuka
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$id]);

// 2. Ambil data artikel
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die("Artikel tidak ditemukan!");
}

// 3. Ambil data Tags untuk artikel ini
$stmtTags = $pdo->prepare("
    SELECT t.name 
    FROM tags t 
    JOIN post_tags pt ON t.id = pt.tag_id 
    WHERE pt.post_id = ?
");
$stmtTags->execute([$id]);
$tags = $stmtTags->fetchAll();

// 4. Ambil data Komentar yang statusnya 'approved'
$stmtComments = $pdo->prepare("
    SELECT c.content, c.created_at, u.username, u.role 
    FROM comments c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.post_id = ? AND c.status = 'approved' 
    ORDER BY c.created_at DESC
");
$stmtComments->execute([$id]);
$comments = $stmtComments->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Optimasi SEO: Menggunakan Meta Description dari database jika ada -->
    <meta name="description" content="<?= htmlspecialchars($post['meta_desc'] ?? 'Baca artikel menarik di Blog Developer.') ?>">
    <title><?= htmlspecialchars($post['title']) ?> - Blog Developer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.quilljs.com/1.3.6/quill.core.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .ql-editor img { max-width: 100%; height: auto; border-radius: 8px; margin-bottom: 1rem; }
        .comment-box { background-color: #f8f9fa; border-radius: 8px; padding: 15px; margin-bottom: 15px; border-left: 4px solid #0d6efd; }
        .comment-admin { border-left: 4px solid #dc3545; background-color: #fff5f5; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">YutaGans Blog</a>
    </div>
</nav>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-body p-md-5">
                    
                    <!-- Judul, Tanggal, dan Views -->
                    <h1 class="card-title fw-bold mb-3"><?= htmlspecialchars($post['title']) ?></h1>
                    <div class="d-flex text-muted mb-4 gap-3">
                        <span><i class="bi bi-calendar3"></i> <?= date('d M Y, H:i', strtotime($post['created_at'])) ?></span>
                        <span><i class="bi bi-eye"></i> <?= $post['views'] ?? 0 ?> Kali dibaca</span>
                    </div>

                    <!-- Tags -->
                    <?php if (count($tags) > 0): ?>
                        <div class="mb-4">
                            <i class="bi bi-tags-fill text-primary"></i> 
                            <?php foreach ($tags as $tag): ?>
                                <span class="badge bg-secondary me-1"><?= htmlspecialchars($tag['name']) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <hr class="mb-4">

                    <!-- Konten Lengkap Artikel -->
                    <div class="ql-editor p-0 mb-5">
                        <?= $post['content'] ?>
                    </div>

                    <hr>
                    
                    <!-- Tombol Navigasi -->
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <a href="index.php" class="btn btn-outline-secondary">← Kembali ke Beranda</a>
                        
                        <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_role'] === 'admin'): ?>
                            <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-warning"><i class="bi bi-pencil-square"></i> Edit Artikel Ini</a>
                        <?php endif; ?>
                    </div>

                    <!-- ================= BAGIAN KOMENTAR ================= -->
                    <h4 class="fw-bold mb-4"><i class="bi bi-chat-dots"></i> Komentar (<?= count($comments) ?>)</h4>

                    <!-- Form Tambah Komentar (Hanya untuk user yang login) -->
                    <?php if (isset($_SESSION['user_logged_in'])): ?>
                        <div class="card bg-light border-0 mb-5">
                            <div class="card-body">
                                <h6>Tinggalkan Komentar sebagai <span class="text-primary fw-bold"><?= htmlspecialchars($_SESSION['username']) ?></span></h6>
                                <form action="add_comment.php" method="POST">
                                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                                    <div class="mb-3">
                                        <textarea class="form-control" name="content" rows="3" placeholder="Tulis komentar Anda di sini..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm">Kirim Komentar</button>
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

</body>
</html>