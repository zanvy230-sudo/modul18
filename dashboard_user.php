<?php
// Fetch some berita for the user to see
include __DIR__ . '/../koneksi.php';
$berita = mysqli_query($conn, "SELECT * FROM tb_berita ORDER BY created_at DESC LIMIT 6");
$jml = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM tb_berita"));
?>

<style>
.welcome-banner {
    background: linear-gradient(135deg, #0a1628, #0d1f1a);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 28px 30px;
    margin-bottom: 28px;
    position: relative; overflow: hidden;
}
.welcome-banner::before {
    content: '';
    position: absolute; top: -40px; right: -40px;
    width: 160px; height: 160px; border-radius: 50%;
    background: radial-gradient(circle, rgba(0,229,176,.12) 0%, transparent 70%);
}
.welcome-banner h2 { font-size: 20px; font-weight: 700; margin-bottom: 6px; }
.welcome-banner p  { font-size: 13.5px; color: var(--muted); }
.stat-pill { display: inline-flex; align-items: center; gap: 7px; background: rgba(0,229,176,.1); border: 1px solid rgba(0,229,176,.2); border-radius: 20px; padding: 5px 14px; font-size: 13px; color: var(--accent); font-weight: 600; margin-top: 16px; }
.berita-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }
.berita-card { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 18px 20px; transition: border-color .18s; }
.berita-card:hover { border-color: rgba(0,229,176,.3); }
.berita-card .meta { font-size: 11px; color: var(--muted); font-family: var(--mono); margin-bottom: 8px; }
.berita-card h4 { font-size: 14px; font-weight: 600; line-height: 1.4; margin-bottom: 10px; }
.berita-card .excerpt { font-size: 13px; color: var(--muted); line-height: 1.55; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>

<div class="page-header">
    <div>
        <h3>Dashboard</h3>
        <div class="subtitle">Halo, <?= htmlspecialchars($_SESSION['user']) ?>!</div>
    </div>
</div>

<div class="welcome-banner">
    <h2>Selamat datang di Admin Panel 👋</h2>
    <p>Anda login sebagai <strong>user</strong>. Anda dapat membaca semua berita yang tersedia.</p>
    <div class="stat-pill">📰 <?= $jml ?> Berita Tersedia</div>
</div>

<div style="margin-bottom:16px;font-size:14px;font-weight:600;color:var(--text);">Berita Terbaru</div>

<div class="berita-grid">
<?php while ($b = mysqli_fetch_assoc($berita)): ?>
<div class="berita-card">
    <div class="meta"><?= htmlspecialchars($b['penulis']) ?> · <?= date('d M Y', strtotime($b['created_at'])) ?></div>
    <h4><?= htmlspecialchars($b['judul']) ?></h4>
    <div class="excerpt"><?= htmlspecialchars($b['isi']) ?></div>
    <a href="index.php?page=detail_berita&id=<?= $b['id'] ?>" class="btn btn-success" style="margin-top:14px;">Baca →</a>
</div>
<?php endwhile; ?>
</div>