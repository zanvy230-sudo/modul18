<?php
include __DIR__ . '/../koneksi.php';

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tb_berita WHERE id=$id");
    header("Location: index.php?page=berita&msg=hapus"); exit;
}

$msg = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'tambah') $msg = '<div class="alert alert-success">✓ Berita berhasil ditambahkan!</div>';
    if ($_GET['msg'] == 'edit')   $msg = '<div class="alert alert-success">✓ Berita berhasil diubah!</div>';
    if ($_GET['msg'] == 'hapus')  $msg = '<div class="alert alert-success">✓ Berita berhasil dihapus!</div>';
}

$result = mysqli_query($conn, "SELECT * FROM tb_berita ORDER BY id DESC");
?>

<div class="page-header">
    <div>
        <h3>Manajemen Berita</h3>
        <div class="subtitle">Kelola artikel dan publikasi berita</div>
    </div>
    <a href="index.php?page=insert_berita" class="btn btn-primary">+ Tambah Berita</a>
</div>

<?= $msg ?>

<table>
    <thead>
        <tr><th>#</th><th>Judul</th><th>Penulis</th><th>Tanggal</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td style="color:var(--muted);font-family:var(--mono);font-size:12px;"><?= $no++ ?></td>
        <td style="font-weight:500;"><?= htmlspecialchars($row['judul']) ?></td>
        <td style="color:var(--muted);font-size:13px;"><?= htmlspecialchars($row['penulis']) ?></td>
        <td style="color:var(--muted);font-family:var(--mono);font-size:12px;"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
        <td>
            <a href="index.php?page=detail_berita&id=<?= $row['id'] ?>" class="btn btn-success">Detail</a>
            <a href="index.php?page=edit_berita&id=<?= $row['id'] ?>"   class="btn btn-warning">Edit</a>
            <a href="index.php?page=berita&hapus=<?= $row['id'] ?>" class="btn btn-danger"
               onclick="return confirm('Yakin hapus berita ini?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
</table>