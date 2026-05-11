<?php
include __DIR__ . '/../koneksi.php';

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tb_user WHERE id=$id");
    header("Location: index.php?page=user&msg=hapus"); exit;
}

$msg = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'tambah') $msg = '<div class="alert alert-success">✓ Data berhasil ditambahkan!</div>';
    if ($_GET['msg'] == 'edit')   $msg = '<div class="alert alert-success">✓ Data berhasil diubah!</div>';
    if ($_GET['msg'] == 'hapus')  $msg = '<div class="alert alert-success">✓ Data berhasil dihapus!</div>';
}

$result = mysqli_query($conn, "SELECT * FROM tb_user ORDER BY id ASC");
?>

<div class="page-header">
    <div>
        <h3>Manajemen User</h3>
        <div class="subtitle">Daftar seluruh pengguna terdaftar</div>
    </div>
    <a href="index.php?page=insert_user" class="btn btn-primary">+ Tambah User</a>
</div>

<?= $msg ?>

<table>
    <thead>
        <tr><th>#</th><th>Nama</th><th>Username</th><th>Role</th><th>Email</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td style="color:var(--muted);font-family:var(--mono);font-size:12px;"><?= $no++ ?></td>
        <td>
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:#000;flex-shrink:0;">
                    <?= strtoupper(substr($row['nama'],0,1)) ?>
                </div>
                <?= htmlspecialchars($row['nama']) ?>
            </div>
        </td>
        <td style="font-family:var(--mono);font-size:13px;color:var(--muted);">@<?= htmlspecialchars($row['username']) ?></td>
        <td><span class="badge badge-<?= $row['role'] ?>"><?= $row['role'] ?></span></td>
        <td style="color:var(--muted);font-size:13px;"><?= htmlspecialchars($row['email']) ?></td>
        <td>
            <a href="index.php?page=detail_user&id=<?= $row['id'] ?>" class="btn btn-success">Detail</a>
            <a href="index.php?page=edit_user&id=<?= $row['id'] ?>"   class="btn btn-warning">Edit</a>
            <a href="index.php?page=user&hapus=<?= $row['id'] ?>" class="btn btn-danger"
               onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
</table>