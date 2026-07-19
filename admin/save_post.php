<?php
require '../config/auth.php';
wajibAdmin();
require '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = $_POST['content'];
    $meta_desc = trim($_POST['meta_desc']);
    
    // Ambil array tag yang dicentang (bisa kosong jika tidak ada yang dicentang)
    $selected_tags = isset($_POST['tags']) ? $_POST['tags'] : [];

    // Buat URL slug dari judul
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    // Tambahkan angka random di akhir agar slug pasti unik (mencegah error duplicate)
    $slug = $slug . '-' . rand(1000, 9999); 

    try {
        // 1. Simpan ke tabel posts
        $stmt = $pdo->prepare("INSERT INTO posts (title, slug, content, meta_desc, status) VALUES (?, ?, ?, ?, 'published')");
        $stmt->execute([$title, $slug, $content, $meta_desc]);
        
        // Dapatkan ID artikel yang baru saja dimasukkan
        $post_id = $pdo->lastInsertId();

        // 2. Simpan relasi ke tabel post_tags
        if (!empty($selected_tags)) {
            $tag_stmt = $pdo->prepare("INSERT INTO post_tags (post_id, tag_id) VALUES (?, ?)");
            foreach ($selected_tags as $tag_id) {
                $tag_stmt->execute([$post_id, $tag_id]);
            }
        }

        // Sukses! Arahkan ke halaman utama Admin
        header("Location: dashboard.php");
        exit();

    } catch (PDOException $e) {
        die("Terjadi kesalahan sistem: " . $e->getMessage());
    }
}
?>