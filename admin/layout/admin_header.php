<?php
    require __DIR__ . '/../../config/auth.php';
    wajibAdmin(); // Kunci rapat-rapat, hanya admin yang boleh melihat ini!
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        .sidebar { min-height: 100vh; width: 250px; }
        .content-wrapper { flex: 1; background-color: #f8f9fa; min-height: 100vh; }
        .nav-link { color: #cfd8dc; }
        .nav-link:hover, .nav-link.active { color: #fff; background-color: rgba(255,255,255,0.1); border-radius: 5px; }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar Desktop -->
    <div class="bg-dark text-white sidebar p-3 d-none d-md-block">
        <h4 class="mb-4 text-center fw-bold text-light">Menu Admin</h4>
        <div class="nav flex-column">
            <a href="dashboard.php" class="nav-link mb-2"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="admin_posts.php" class="nav-link mb-2"><i class="bi bi-file-earmark-text me-2"></i> Kelola Konten</a>
            <a href="admin_tags.php" class="nav-link mb-2"><i class="bi bi-tags me-2"></i> Kelola Tags</a>
            <a href="admin_comments.php" class="nav-link mb-2"><i class="bi bi-chat-left-text me-2"></i> Komentar</a>
            <a href="admin_users.php" class="nav-link mb-2"><i class="bi bi-people me-2"></i> Pengguna</a>
            <hr class="text-secondary">
            <a href="../index.php" class="nav-link mb-2"><i class="bi bi-box-arrow-up-right me-2"></i> Lihat Website</a>
            <a href="../logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
        </div>
    </div>

    <!-- Main Content Wrapper -->
    <div class="content-wrapper">
        <!-- Navbar Khusus Tampilan Mobile -->
        <nav class="navbar navbar-dark bg-dark d-md-none px-3 shadow-sm">
            <a class="navbar-brand fw-bold" href="#">Admin Menu</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                <span class="navbar-toggler-icon"></span>
            </button>
        </nav>

        <!-- Offcanvas Sidebar Mobile -->
        <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileSidebar">
            <div class="offcanvas-header border-bottom border-secondary">
                <h5 class="offcanvas-title fw-bold">Menu Admin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <div class="nav flex-column">
                    <a href="dashboard.php" class="nav-link mb-2"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                    <a href="admin_posts.php" class="nav-link mb-2"><i class="bi bi-file-earmark-text me-2"></i> Kelola Konten</a>
                    <a href="admin_tags.php" class="nav-link mb-2"><i class="bi bi-tags me-2"></i> Kelola Tags</a>
                    <a href="admin_comments.php" class="nav-link mb-2"><i class="bi bi-chat-left-text me-2"></i> Komentar</a>
                    <hr class="text-secondary">
                    <a href="../index.php" class="nav-link mb-2"><i class="bi bi-box-arrow-up-right me-2"></i> Lihat Website</a>
                    <a href="../logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
                </div>
            </div>
        </div>

        <!-- Area Konten Utama -->
        <div class="p-4">