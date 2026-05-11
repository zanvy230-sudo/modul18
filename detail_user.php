<?php
include __DIR__ . '/../koneksi.php';
$id  = (int)$_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tb_user WHERE id=$id"));

if (!$row) {
    echo "<p>Data tidak ditemukan.</p>";
    echo "<a href='index.php?page=user' class='btn btn-secondary'>Kembali</a>";
    exit;
}
?>

<div class="page-header">
    <div>
        <h3>Detail User</h3>
        <div class="subtitle">Informasi lengkap akun pengguna</div>
    </div>
    <a href="index.php?page=user" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card" style="max-width:480px;">
    <!-- Avatar row -->
    <div style="display:flex;align-items:center;gap:16px;padding-bottom:20px;margin-bottom:20px;border-bottom:1px solid var(--border);">
        <div style="width:54px;height:54px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));display:flex;align-items:center;justify-content:center;font-weight:800;font-size:22px;color:#000;">
            <?= strtoupper(substr($row['nama'],0,1)) ?>
        </div>
        <div>
            <div style="font-size:17px;font-weight:700;"><?= htmlspecialchars($row['nama']) ?></div>
            <span class="badge badge-<?= $row['role'] ?>"><?= $row['role'] ?></span>
        </div>
    </div>

    <table class="detail-table">
        <tr><th>ID</th><td style="font-family:var(--mono);color:var(--muted);">#<?= $row['id'] ?></td></tr>
        <tr><th>Username</th><td style="font-family:var(--mono);">@<?= htmlspecialchars($row['username']) ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($row['email']) ?></td></tr>
        <tr><th>Role</th><td><span class="badge badge-<?= $row['role'] ?>"><?= $row['role'] ?></span></td></tr>
    </table>

    <?php if ($_SESSION['role'] == 'admin'): ?>
    <div style="margin-top:20px;display:flex;gap:10px;">
        <a href="index.php?page=edit_user&id=<?= $row['id'] ?>" class="btn btn-warning">Edit</a>
        <a href="index.php?page=user" class="btn btn-secondary">Kembali</a>
    </div>
    <?php endif; ?>
</div>