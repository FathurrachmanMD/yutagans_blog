<?php
require '../config/auth.php';
wajibLogin(); // Keamanan: Hanya admin yang boleh mengupload gambar

// Pastikan request adalah POST dan ada file yang dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    
    // Konfigurasi folder dan nama file
    $targetDir = "../uploads/";
    
    // Buat folder jika belum ada
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Buat nama file unik untuk mencegah bentrok
    $fileName = time() . '_' . basename($file["name"]);
    $targetFilePath = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    // Validasi format file (hanya gambar)
    $allowedTypes = array('jpg', 'png', 'jpeg', 'gif', 'webp');
    
    if (in_array($fileType, $allowedTypes)) {
        // Pindahkan file dari folder sementara (tmp) ke folder uploads
        if (move_uploaded_file($file["tmp_name"], $targetFilePath)) {
            // Berhasil, kembalikan URL file dalam bentuk JSON
            echo json_encode(['url' => $targetFilePath]);
            exit();
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Gagal menyimpan gambar di server.']);
            exit();
        }
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Format file tidak diizinkan. Hanya JPG, PNG, GIF, WEBP.']);
        exit();
    }
}
?>