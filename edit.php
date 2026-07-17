<?php
require 'auth.php';
wajibLogin();
require 'db.php';

// Pastikan ada parameter ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

// Jika artikel tidak ditemukan
if (!$post) {
    die("Artikel tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Artikel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        #editor { height: 400px; }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title mb-4">Edit Artikel</h2>
            
            <form action="update_post.php" method="POST" id="editForm">
                <!-- Input tersembunyi untuk ID -->
                <input type="hidden" name="id" value="<?= $post['id'] ?>">

                <div class="mb-3">
                    <label for="title" class="form-label">Judul Artikel</label>
                    <!-- Isi value dengan judul lama -->
                    <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Konten</label>
                    <!-- Trik QuillJS: Tulis konten lama langsung di dalam div editor, Quill akan otomatis merendernya -->
                    <div id="editor"><?= $post['content'] ?></div>
                    
                    <input type="hidden" name="content" id="content">
                </div>
                
                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    // 1. Fungsi untuk menangani klik tombol gambar
    function imageHandler() {
        const input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
        input.click();

        input.onchange = async () => {
            const file = input.files[0];
            if (/^image\//.test(file.type)) {
                // Gambar valid, kirim ke server
                uploadToServer(file);
            } else {
                alert('Pilih file gambar yang valid.');
            }
        };
    }

    // 2. Fungsi untuk mengirim gambar ke PHP via AJAX (Fetch API)
    function uploadToServer(file) {
        const formData = new FormData();
        formData.append('image', file);

        fetch('upload_image.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(result => {
            if (result.url) {
                // Jika sukses, masukkan URL gambar ke dalam editor
                insertToEditor(result.url);
            } else {
                alert(result.error || 'Terjadi kesalahan saat mengupload gambar.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Upload gagal. Periksa koneksi atau console log.');
        });
    }

    // 3. Fungsi untuk menyisipkan tag <img> dengan URL dari server ke posisi kursor
    function insertToEditor(url) {
        // Ambil posisi kursor saat ini
        const range = quill.getSelection(true);
        // Sisipkan gambar
        quill.insertEmbed(range.index, 'image', url);
        // Pindahkan kursor ke sebelah kanan gambar
        quill.setSelection(range.index + 1);
    }

    // 4. Inisialisasi QuillJS dengan Custom Handler
    var quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: {
                container: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote', 'code-block'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['link', 'image'], // Tombol gambar
                    ['clean']
                ],
                handlers: {
                    // Bajak aksi tombol gambar bawaan Quill dengan fungsi imageHandler kita
                    image: imageHandler
                }
            }
        }
    });

    // 5. Tangkap event submit untuk menyimpan isi editor (Sama seperti sebelumnya)
    document.getElementById('editForm').onsubmit = function() {
        var htmlContent = quill.root.innerHTML;
        document.getElementById('content').value = htmlContent;
    };
</script>

</body>
</html>