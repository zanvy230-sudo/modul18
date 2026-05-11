<?php
include __DIR__ . '/../koneksi.php';
$id  = (int)$_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tb_berita WHERE id=$id"));

if (!$row) {
    echo "<p>Data tidak ditemukan.</p>";
    echo "<a href='index.php?page=berita' class='btn btn-secondary'>Kembali</a>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi   = mysqli_real_escape_string($conn, $_POST['isi']);
    mysqli_query($conn, "UPDATE tb_berita SET judul='$judul', isi='$isi' WHERE id=$id");
    header("Location: index.php?page=berita&msg=edit"); exit;
}
?>

<div class="page-header">
    <div>
        <h3>Edit Berita</h3>
        <div class="subtitle">Perbarui konten artikel</div>
    </div>
    <a href="index.php?page=berita" class="btn btn-secondary">← Kembali</a>
</div>

<div class="form-card" style="max-width:680px;">
    <form method="POST" action="index.php?page=edit_berita&id=<?= $id ?>">
        <div class="form-group">
            <label>Judul Berita</label>
            <input type="text" name="judul" value="<?= htmlspecialchars($row['judul']) ?>" required>
        </div>
        <div class="form-group">
            <label>Isi Berita</label>
            <textarea name="isi" rows="8" required><?= htmlspecialchars($row['isi']) ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
            <a href="index.php?page=berita" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>