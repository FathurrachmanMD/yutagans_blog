<?php
require '../config/db.php';
include 'layout/admin_header.php';

// Proses Hapus Artikel
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM posts WHERE id = ?")->execute([$id]);
    echo "<script>window.location = 'admin_posts.php';</script>";
}

// Ambil semua artikel
$stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-secondary"><i class="bi bi-file-earmark-text"></i> Kelola Konten</h2>
    <a href="create.php" class="btn btn-primary fw-bold"><i class="bi bi-plus-lg"></i> Tulis Artikel Baru</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Judul Artikel</th>
                        <th>Tanggal Publikasi</th>
                        <th>Views</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $index => $post): ?>
                    <tr>
                        <td class="ps-4"><?= $index + 1 ?></td>
                        <td class="fw-bold">
                            <a href="../post.php?id=<?= $post['id'] ?>" target="_blank" class="text-decoration-none text-dark">
                                <?= htmlspecialchars($post['title']) ?>
                            </a>
                        </td>
                        <td class="text-muted"><?= date('d M Y, H:i', strtotime($post['created_at'])) ?></td>
                        <td><span class="badge bg-info text-dark"><i class="bi bi-eye"></i> <?= $post['views'] ?></span></td>
                        <td class="text-end pe-4">
                            <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            <a href="admin_posts.php?delete=<?= $post['id'] ?>" class="btn btn-sm btn-outline-danger ms-1" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');" title="Hapus"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($posts)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada artikel yang ditulis.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'layout/admin_footer.php'; ?>