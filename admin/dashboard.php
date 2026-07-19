<?php
require '../config/db.php';
// Memanggil tata letak Sidebar dan Navigasi
include 'layout/admin_header.php';

// Mengambil jumlah data untuk ditampilkan di statistik
$total_posts = $pdo->query("SELECT count(*) FROM posts")->fetchColumn();
$total_users = $pdo->query("SELECT count(*) FROM users WHERE role = 'reader'")->fetchColumn();
$total_comments = $pdo->query("SELECT count(*) FROM comments")->fetchColumn();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-secondary">Dashboard Statistik</h2>
    <a href="create.php" class="btn btn-primary"><i class="bi bi-pencil-square me-1"></i> Tulis Artikel</a>
</div>

<div class="row">
    <!-- Kartu Total Artikel -->
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-primary shadow-sm h-100 border-0">
            <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                <i class="bi bi-file-earmark-text display-4 mb-2"></i>
                <h1 class="fw-bold"><?= $total_posts ?></h1>
                <h5 class="mb-0">Total Artikel</h5>
            </div>
        </div>
    </div>
    
    <!-- Kartu Total Pembaca -->
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-success shadow-sm h-100 border-0">
            <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                <i class="bi bi-people display-4 mb-2"></i>
                <h1 class="fw-bold"><?= $total_users ?></h1>
                <h5 class="mb-0">Pembaca Terdaftar</h5>
            </div>
        </div>
    </div>
    
    <!-- Kartu Total Komentar -->
    <div class="col-md-4 mb-4">
        <div class="card text-dark bg-warning shadow-sm h-100 border-0">
            <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                <i class="bi bi-chat-left-text display-4 mb-2"></i>
                <h1 class="fw-bold"><?= $total_comments ?></h1>
                <h5 class="mb-0">Total Komentar</h5>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mt-3">
    <div class="card-body text-center p-5 text-secondary">
        <h5>Selamat Datang di Halaman Admin!</h5>
        <p>Silakan gunakan menu di sebelah kiri untuk mengelola konten, tag, dan komentar.</p>
    </div>
</div>

<?php
// Memanggil penutup tata letak dan Javascript
include 'layout/admin_footer.php';
?>