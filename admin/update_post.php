<?php
require '../config/auth.php';
wajibAdmin();
require '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $title = trim($_POST['title']);
    $content = $_POST['content'];
    $meta_desc = trim($_POST['meta_desc']);
    
    $selected_tags = isset($_POST['tags']) ? $_POST['tags'] : [];

    try {
        // 1. Update data artikel di tabel posts (Catatan: kita tidak mengubah slug agar URL lama tidak rusak/error 404 di Google)
        $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, meta_desc = ? WHERE id = ?");
        $stmt->execute([$title, $content, $meta_desc, $id]);
        
        // 2. Hapus semua relasi tag lama untuk artikel ini
        $pdo->prepare("DELETE FROM post_tags WHERE post_id = ?")->execute([$id]);

        // 3. Masukkan tag baru yang dicentang (jika ada)
        if (!empty($selected_tags)) {
            $tag_stmt = $pdo->prepare("INSERT INTO post_tags (post_id, tag_id) VALUES (?, ?)");
            foreach ($selected_tags as $tag_id) {
                $tag_stmt->execute([$id, $tag_id]);
            }
        }

        header("Location: dashboard.php");
        exit();

    } catch (PDOException $e) {
        die("Terjadi kesalahan sistem saat update: " . $e->getMessage());
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>