<?php
include __DIR__ . '/../koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi     = mysqli_real_escape_string($conn, $_POST['isi']);
    $penulis = mysqli_real_escape_string($conn, $_SESSION['username']);
    mysqli_query($conn, "INSERT INTO tb_berita (judul, isi, penulis) VALUES ('$judul','$isi','$penulis')");
    header("Location: index.php?page=berita&msg=tambah"); exit;
}
?>

<div class="page-header">
    <div>
        <h3>Tambah Berita</h3>
        <div class="subtitle">Buat artikel berita baru</div>
    </div>
    <a href="index.php?page=berita" class="btn btn-secondary">← Kembali</a>
</div>

<div class="form-card" style="max-width:680px;">
    <form method="POST" action="index.php?page=insert_berita">
        <div class="form-group">
            <label>Judul Berita</label>
            <input type="text" name="judul" placeholder="Tulis judul yang menarik..." required>
        </div>
        <div class="form-group">
            <label>Isi Berita</label>
            <textarea name="isi" rows="8" placeholder="Tulis konten berita di sini..." required></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Publikasikan</button>
            <a href="index.php?page=berita" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>