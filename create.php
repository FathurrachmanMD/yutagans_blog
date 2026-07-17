<?php
    require 'auth.php';
    wajibLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tulis Artikel Baru - Admin</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- QuillJS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
    <style>
        #editor { height: 400px; } /* Tinggi area mengetik */
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title mb-4">Tulis Artikel Baru</h2>
            
            <form action="save_post.php" method="POST" id="blogForm">
                <div class="mb-3">
                    <label for="title" class="form-label">Judul Artikel</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Konten</label>
                    <!-- Area QuillJS akan dirender di sini -->
                    <div id="editor"></div>
                    
                    <!-- Input tersembunyi untuk menyimpan HTML dari QuillJS -->
                    <input type="hidden" name="content" id="content">
                </div>
                
                <button type="submit" class="btn btn-primary">Publikasikan Artikel</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<!-- QuillJS JS -->
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    // Inisialisasi QuillJS
    const quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                ['blockquote', 'code-block'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['link', 'image'],
                ['clean']
            ]
        }
    });

    // Event listener saat form disubmit
    document.getElementById('blogForm').onsubmit = function() {
        // Ambil HTML dari editor dan masukkan ke input tersembunyi
        var htmlContent = quill.root.innerHTML;
        document.getElementById('content').value = htmlContent;
    };
</script>

</body>
</html>