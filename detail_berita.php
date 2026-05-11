<?php
include __DIR__ . '/../koneksi.php';

if (isset($_GET['id'])) {
    $id  = (int)$_GET['id'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tb_berita WHERE id=$id"));
    if (!$row) {
        echo "<p>Data tidak ditemukan.</p>";
        echo "<a href='index.php?page=berita' class='btn btn-secondary'>Kembali</a>";
        exit;
    }
?>
<div class="page-header">
    <div>
        <h3>Detail Berita</h3>
        <div class="subtitle">Isi lengkap artikel</div>
    </div>
    <?php if ($_SESSION['role'] == 'admin'): ?>
    <a href="index.php?page=berita" class="btn btn-secondary">← Kembali</a>
    <?php else: ?>
    <a href="index.php?page=detail_berita" class="btn btn-secondary">← Semua Berita</a>
    <?php endif; ?>
</div>

<div class="card" style="max-width:720px;">
    <div style="margin-bottom:18px;padding-bottom:18px;border-bottom:1px solid var(--border);">
        <h2 style="font-size:20px;font-weight:700;line-height:1.4;margin-bottom:10px;"><?= htmlspecialchars($row['judul']) ?></h2>
        <div style="display:flex;gap:16px;font-size:12.5px;color:var(--muted);font-family:var(--mono);">
            <span>✍ <?= htmlspecialchars($row['penulis']) ?></span>
            <span>📅 <?= date('d M Y, H:i', strtotime($row['created_at'])) ?></span>
        </div>
    </div>
    <div style="font-size:14.5px;line-height:1.75;color:#c8d0e0;">
        <?= nl2br(htmlspecialchars($row['isi'])) ?>
    </div>
    <?php if ($_SESSION['role'] == 'admin'): ?>
    <div style="margin-top:24px;padding-top:18px;border-top:1px solid var(--border);display:flex;gap:10px;">
        <a href="index.php?page=edit_berita&id=<?= $row['id'] ?>" class="btn btn-warning">Edit</a>
        <a href="index.php?page=berita" class="btn btn-secondary">Kembali</a>
    </div>
    <?php endif; ?>
</div>

<?php } else {
    $result = mysqli_query($conn, "SELECT * FROM tb_berita ORDER BY id DESC");
?>
<div class="page-header">
    <div>
        <h3>Daftar Berita</h3>
        <div class="subtitle">Semua artikel berita tersedia</div>
    </div>
</div>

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
            <a href="index.php?page=detail_berita&id=<?= $row['id'] ?>" class="btn btn-success">Baca</a>
        </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php } ?>