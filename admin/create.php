<?php
require '../config/db.php';
include 'layout/admin_header.php'; // Menggunakan layout Dashboard

// Ambil semua tag untuk ditampilkan di form
$tags = $pdo->query("SELECT * FROM tags ORDER BY name ASC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-secondary"><i class="bi bi-pencil-square"></i> Tulis Artikel Baru</h2>
</div>

<div class="card shadow-sm border-0 mb-5">
    <div class="card-body p-4">
        <form action="save_post.php" method="POST" id="blogForm">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Artikel</label>
                        <input type="text" class="form-control form-control-lg" name="title" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Konten Artikel</label>
                        <!-- Area Editor -->
                        <div id="editor" style="height: 500px;"></div>
                        <input type="hidden" name="content" id="content">
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Pengaturan SEO -->
                    <div class="card bg-light border-0 mb-3">
                        <div class="card-body">
                            <label class="form-label fw-bold"><i class="bi bi-search"></i> SEO Meta Description</label>
                            <textarea class="form-control" name="meta_desc" rows="3" placeholder="Deskripsi singkat untuk Google pencarian (Maks 160 karakter)" maxlength="160"></textarea>
                            <small class="text-muted">Opsional, tapi sangat disarankan untuk SEO.</small>
                        </div>
                    </div>

                    <!-- Pengaturan Tags -->
                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body">
                            <label class="form-label fw-bold"><i class="bi bi-tags"></i> Pilih Tags</label>
                            <div class="border rounded p-2 bg-white" style="max-height: 150px; overflow-y: auto;">
                                <?php foreach ($tags as $tag): ?>
                                    <div class="form-check">
                                        <!-- Perhatikan nama input array: tags[] -->
                                        <input class="form-check-input" type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" id="tag_<?= $tag['id'] ?>">
                                        <label class="form-check-label" for="tag_<?= $tag['id'] ?>">
                                            <?= htmlspecialchars($tag['name']) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                                <?php if(empty($tags)) echo "<small class='text-muted'>Belum ada tag. Buat di menu Kelola Tags.</small>"; ?>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 mb-2">Publikasikan Artikel</button>
                    <a href="dashboard.php" class="btn btn-outline-secondary w-100">Batal</a>
                </div>
            </div>
            
        </form>
    </div>
</div>

<!-- Tambahkan QuillJS Core dan Script dari versi sebelumnya di sini -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    // Copy-paste fungsi imageHandler, uploadToServer, dan insertToEditor dari kode Anda yang sebelumnya
    function imageHandler() {
        const input = document.createElement('input');
        input.setAttribute('type', 'file'); input.setAttribute('accept', 'image/*'); input.click();
        input.onchange = async () => {
            const file = input.files[0];
            if (/^image\//.test(file.type)) { uploadToServer(file); } else { alert('File tidak valid.'); }
        };
    }
    function uploadToServer(file) {
        const formData = new FormData(); formData.append('image', file);
        fetch('upload_image.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(result => { if (result.url) insertToEditor(result.url); else alert(result.error); })
        .catch(error => console.error('Error:', error));
    }
    function insertToEditor(url) {
        const range = quill.getSelection(true);
        quill.insertEmbed(range.index, 'image', url);
        quill.setSelection(range.index + 1);
    }

    var quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: {
                container: [ [{ 'header': [1, 2, 3, false] }], ['bold', 'italic', 'underline'], ['blockquote', 'code-block'], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'image'], ['clean'] ],
                handlers: { image: imageHandler }
            }
        }
    });

    document.getElementById('blogForm').onsubmit = function() {
        document.getElementById('content').value = quill.root.innerHTML;
    };
</script>

<?php include 'layout/admin_footer.php'; ?>