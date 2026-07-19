<?php
require '../config/db.php';
include 'layout/admin_header.php'; // Memanggil header admin

// Proses Tambah Tag
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_tag'])) {
    $name = trim($_POST['tag_name']);
    // Membuat slug sederhana (misal "Tutorial PHP" menjadi "tutorial-php")
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    
    if (!empty($name)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO tags (name, slug) VALUES (?, ?)");
            $stmt->execute([$name, $slug]);
            $success = "Tag berhasil ditambahkan!";
        } catch (PDOException $e) {
            $error = "Gagal! Tag mungkin sudah ada.";
        }
    }
}

// Proses Hapus Tag
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM tags WHERE id = ?")->execute([$id]);
    echo "<script>window.location = 'admin_tags.php';</script>";
}

// Ambil semua tag
$tags = $pdo->query("SELECT * FROM tags ORDER BY name ASC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-secondary"><i class="bi bi-tags"></i> Kelola Tags</h2>
</div>

<?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
<?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<div class="row">
    <!-- Form Tambah Tag -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title mb-3">Tambah Tag Baru</h5>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Nama Tag</label>
                        <input type="text" name="tag_name" class="form-control" placeholder="Contoh: Tutorial PHP" required>
                    </div>
                    <button type="submit" name="add_tag" class="btn btn-primary w-100">Simpan Tag</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Tag -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Tag</th>
                            <th>Slug</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tags as $index => $tag): ?>
                        <tr>
                            <td class="ps-3"><?= $index + 1 ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($tag['name']) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($tag['slug']) ?></td>
                            <td class="text-end pe-3">
                                <a href="admin_tags.php?delete=<?= $tag['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus tag ini?');"><i class="bi bi-trash"></i> Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($tags)) echo "<tr><td colspan='4' class='text-center py-3'>Belum ada tag</td></tr>"; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'layout/admin_footer.php'; ?>