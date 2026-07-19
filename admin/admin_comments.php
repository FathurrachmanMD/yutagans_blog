<?php
require '../config/db.php';
include 'layout/admin_header.php';

// Proses Hapus Komentar
if (isset($_GET['delete'])) {
    $comment_id = $_GET['delete'];
    $pdo->prepare("DELETE FROM comments WHERE id = ?")->execute([$comment_id]);
    echo "<script>window.location = 'admin_comments.php';</script>";
}

// Proses Ubah Status (Approve / Pending)
if (isset($_GET['toggle_status']) && isset($_GET['current'])) {
    $comment_id = $_GET['toggle_status'];
    $new_status = ($_GET['current'] === 'approved') ? 'pending' : 'approved';
    $pdo->prepare("UPDATE comments SET status = ? WHERE id = ?")->execute([$new_status, $comment_id]);
    echo "<script>window.location = 'admin_comments.php';</script>";
}

// Ambil data komentar beserta judul post dan username pengirim
$query = "
    SELECT c.id, c.content, c.status, c.created_at, p.title as post_title, u.username 
    FROM comments c
    JOIN posts p ON c.post_id = p.id
    JOIN users u ON c.user_id = u.id
    ORDER BY c.created_at DESC
";
$comments = $pdo->query($query)->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-secondary"><i class="bi bi-chat-left-text"></i> Kelola Komentar</h2>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Pengirim</th>
                        <th>Komentar</th>
                        <th>Artikel</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($comments as $comment): ?>
                    <tr>
                        <td class="ps-4 fw-bold">
                            <i class="bi bi-person-circle text-secondary"></i> <?= htmlspecialchars($comment['username']) ?>
                            <br><small class="text-muted fw-normal"><?= date('d M Y', strtotime($comment['created_at'])) ?></small>
                        </td>
                        <td style="max-width: 300px;" class="text-truncate" title="<?= htmlspecialchars($comment['content']) ?>">
                            <?= htmlspecialchars($comment['content']) ?>
                        </td>
                        <td class="text-muted text-truncate" style="max-width: 200px;">
                            <?= htmlspecialchars($comment['post_title']) ?>
                        </td>
                        <td>
                            <?php if ($comment['status'] === 'approved'): ?>
                                <span class="badge bg-success">Disetujui</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Disembunyikan</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <!-- Tombol Toggle Status -->
                            <?php if ($comment['status'] === 'approved'): ?>
                                <a href="admin_comments.php?toggle_status=<?= $comment['id'] ?>&current=approved" class="btn btn-sm btn-outline-warning" title="Sembunyikan Komentar"><i class="bi bi-eye-slash"></i></a>
                            <?php else: ?>
                                <a href="admin_comments.php?toggle_status=<?= $comment['id'] ?>&current=pending" class="btn btn-sm btn-outline-success" title="Tampilkan Komentar"><i class="bi bi-check-circle"></i></a>
                            <?php endif; ?>
                            
                            <!-- Tombol Hapus -->
                            <a href="admin_comments.php?delete=<?= $comment['id'] ?>" class="btn btn-sm btn-outline-danger ms-1" onclick="return confirm('Hapus permanen komentar ini?');" title="Hapus"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($comments)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada komentar sama sekali.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'layout/admin_footer.php'; ?>