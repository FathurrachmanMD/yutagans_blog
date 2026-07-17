<?php
session_start();

// Fungsi untuk melempar user ke halaman login jika belum login
function wajibLogin() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: login.php");
        exit();
    }
}
?>