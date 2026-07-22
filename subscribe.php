<?php
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO subscribers (email) VALUES (?)");
            $stmt->execute([$email]);
            echo "<script>alert('Terima kasih telah berlangganan!'); window.location.href='index.php';</script>";
        } catch (PDOException $e) {
            // Jika email sudah terdaftar (error duplicate)
            echo "<script>alert('Email ini sudah terdaftar.'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('Format email tidak valid.'); window.location.href='index.php';</script>";
    }
} else {
    header("Location: index.php");
}
?>