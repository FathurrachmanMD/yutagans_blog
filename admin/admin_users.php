<?php
require '../config/db.php';
include 'layout/admin_header.php';

// Proses Hapus User
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Keamanan: Cegah Admin menghapus akunnya sendiri yang sedang dipakai login
    if ($id != $_SESSION['user_id']) {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    } else {
        echo "<script>alert('Anda tidak bisa menghapus akun Anda sendiri!');</script>";
    }
    echo "<script>window.location = 'admin_users.php';</script>";
}

// Proses Ubah Role (Jadikan Admin / Jadikan Reader)
if (isset($_GET['toggle_role']) && isset($_GET['current'])) {
    $id = $_GET['toggle_role'];
    $new_role = ($_GET['current'] === 'admin') ? 'reader' : 'admin';
    
    // Keamanan: Cegah Admin menurunkan jabatannya sendiri agar tidak terkunci dari dashboard
    if ($id != $_SESSION['user_id']) {
        $pdo->prepare("UPDATE users SET role = ? WHERE id = ?")->execute([$new_role, $id]);
    }
    echo "<script>window.location = 'admin_users.php';</script>";
}

// Ambil semua data pengguna
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-secondary"><i class="bi bi-people"></i> Kelola Pengguna</h2>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Username</th>
                        <th>Role / Hak Akses</th>
                        <th>Tanggal Terdaftar</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $index => $user): ?>
                    <tr>
                        <td class="ps-4"><?= $index + 1 ?></td>
                        <td class="fw-bold"><i class="bi bi-person-circle text-secondary me-2"></i><?= htmlspecialchars($user['username']) ?></td>
                        <td>
                            <?php if ($user['role'] === 'admin'): ?>
                                <span class="badge bg-danger">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-success">Reader</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted"><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                        <td class="text-end pe-4">
                            
                            <!-- Jangan tampilkan tombol aksi untuk akun sendiri yang sedang login -->
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                
                                <!-- Tombol Ubah Role -->
                                <?php if ($user['role'] === 'admin'): ?>
                                    <a href="admin_users.php?toggle_role=<?= $user['id'] ?>&current=admin" class="btn btn-sm btn-outline-warning" title="Turunkan jadi Reader" onclick="return confirm('Jadikan user ini sebagai Reader biasa?');"><i class="bi bi-arrow-down-circle"></i></a>
                                <?php else: ?>
                                    <a href="admin_users.php?toggle_role=<?= $user['id'] ?>&current=reader" class="btn btn-sm btn-outline-success" title="Jadikan Admin" onclick="return confirm('Angkat user ini menjadi Admin?');"><i class="bi bi-arrow-up-circle"></i></a>
                                <?php endif; ?>
                                
                                <!-- Tombol Hapus User -->
                                <a href="admin_users.php?delete=<?= $user['id'] ?>" class="btn btn-sm btn-outline-danger ms-1" onclick="return confirm('Hapus permanen akun pengguna ini?');" title="Hapus Akun"><i class="bi bi-trash"></i></a>
                                
                            <?php else: ?>
                                <span class="text-muted small fst-italic">Akun Anda</span>
                            <?php endif; ?>
                            
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'layout/admin_footer.php'; ?>