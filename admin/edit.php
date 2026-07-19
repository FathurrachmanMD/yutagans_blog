<?php
require '../config/db.php';
include 'layout/admin_header.php'; // Menggunakan layout Dashboard

// Pastikan ada parameter ID
if (!isset($_GET['id'])) {
    echo "<script>window.location = 'dashboard.php';</script>";
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die("Artikel tidak ditemukan!");
}

// Ambil semua tag
$tags = $pdo->query("SELECT * FROM tags ORDER BY name ASC")->fetchAll();

// Ambil tag yang sudah dipilih (tersimpan) untuk artikel ini
$stmt_current_tags = $pdo->prepare("SELECT tag_id FROM post_tags WHERE post_id = ?");
$stmt_current_tags->execute([$id]);
// FetchColumn mengambil data menjadi array 1 dimensi berisi ID tag
$current_tags = $stmt_current_tags->fetchAll(PDO::FETCH_COLUMN); 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-secondary"><i class="bi bi-pencil-square"></i> Edit Artikel</h2>
</div>

<div class="card shadow-sm border-0 mb-5">
    <div class="card-body p-4">
        <form action="update_post.php" method="POST" id="editForm">
            <input type="hidden" name="id" value="<?= $post['id'] ?>">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Artikel</label>
                        <input type="text" class="form-control form-control-lg" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Konten Artikel</label>
                        <div id="editor" style="height: 500px;"><?= $post['content'] ?></div>
                        <input type="hidden" name="content" id="content">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-light border-0 mb-3">
                        <div class="card-body">
                            <label class="form-label fw-bold"><i class="bi bi-search"></i> SEO Meta Description</label>
                            <textarea class="form-control" name="meta_desc" rows="3" maxlength="160"><?= htmlspecialchars($post['meta_desc'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body">
                            <label class="form-label fw-bold"><i class="bi bi-tags"></i> Pilih Tags</label>
                            <div class="border rounded p-2 bg-white" style="max-height: 150px; overflow-y: auto;">
                                <?php foreach ($tags as $tag): 
                                    // Cek apakah ID tag ini ada di dalam array $current_tags
                                    $isChecked = in_array($tag['id'], $current_tags) ? 'checked' : '';
                                ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" id="tag_<?= $tag['id'] ?>" <?= $isChecked ?>>
                                        <label class="form-check-label" for="tag_<?= $tag['id'] ?>">
                                            <?= htmlspecialchars($tag['name']) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 mb-2">Simpan Perubahan</button>
                    <a href="dashboard.php" class="btn btn-outline-secondary w-100">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>

<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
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

    document.getElementById('editForm').onsubmit = function() {
        document.getElementById('content').value = quill.root.innerHTML;
    };
</script>

<?php include 'layout/admin_footer.php'; ?>