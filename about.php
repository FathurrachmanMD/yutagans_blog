<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang Saya - YutaGans Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<!-- Panggil Navbar Anda di sini -->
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
                <li class="nav-item"><a class="nav-link active" href="about.php">Tentang Saya</a></li>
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
            <div class="card shadow-sm border-0 rounded-4 p-4 p-md-5">
                <h1 class="fw-bold mb-4 border-bottom pb-3">Tentang Kami</h1>
                
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80" alt="Tim Kami" class="img-fluid rounded-4 mb-4">
                
                <h4 class="fw-bold mt-4">Visi Kami</h4>
                <p class="text-secondary text-justify">
                    Blog Developer dibangun dengan semangat untuk berbagi ilmu seputar dunia teknologi, pemrograman, dan ekosistem digital. Kami percaya bahwa edukasi teknologi harus dapat diakses secara gratis, mudah dipahami, dan relevan dengan kebutuhan industri masa kini.
                </p>

                <h4 class="fw-bold mt-4">Apa yang Kami Bahas?</h4>
                <ul class="text-secondary">
                    <li>Tutorial Pemrograman Web (PHP, JavaScript, CSS)</li>
                    <li>Pengembangan CMS dan Framework</li>
                    <li>Tips & Trik Optimasi SEO</li>
                    <li>Keamanan Website dan Server</li>
                </ul>

                <hr class="my-5">
                
                <div class="text-center bg-light p-4 rounded-4">
                    <h5 class="fw-bold mb-3">Ingin Bekerja Sama?</h5>
                    <p class="text-muted small">Jika Anda memiliki pertanyaan, penawaran kerja sama, atau ingin berkontribusi, silakan hubungi kami via email.</p>
                    <a href="mailto:admin@blogdeveloper.com" class="btn btn-primary"><i class="bi bi-envelope-fill me-2"></i> Hubungi Kami</a>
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

<!-- Letakkan Footer Anda di sini -->

</body>
</html>