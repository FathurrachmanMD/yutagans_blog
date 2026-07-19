<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Fungsi untuk halaman yang HANYA BOLEH diakses ADMIN (contoh: create, edit, hapus, dashboard)
    function wajibAdmin() {
        if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: ../login.php?error=Akses ditolak. Anda harus login sebagai Admin.");
            exit();
        }
    }

    // Fungsi untuk halaman yang butuh login apa saja (Admin / Reader), misalnya untuk komentar
    function wajibLogin() {
        if (!isset($_SESSION['user_logged_in'])) {
            header("Location: ../login.php?error=Silakan login terlebih dahulu.");
            exit();
        }
    }
?>