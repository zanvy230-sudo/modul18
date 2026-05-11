<?php include __DIR__ . '/../koneksi.php';
$jml_user   = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_user"));
$jml_berita = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_berita"));
$jml_admin  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_user WHERE role='admin'"));
?>

<style>
.stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 32px; }
.stat-card { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 22px 24px; position: relative; overflow: hidden; }
.stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--c); }
.stat-card.c1 { --c: linear-gradient(90deg, #00aaff, #0066ff); }
.stat-card.c2 { --c: linear-gradient(90deg, #00e5b0, #00aa80); }
.stat-card.c3 { --c: linear-gradient(90deg, #ffb547, #ff7c00); }
.stat-label { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin-bottom: 10px; }
.stat-num { font-size: 38px; font-weight: 800; font-family: var(--mono); line-height: 1; }
.stat-card.c1 .stat-num { color: var(--accent2); }
.stat-card.c2 .stat-num { color: var(--accent); }
.stat-card.c3 .stat-num { color: var(--warning); }

.section-title { font-size: 14px; font-weight: 700; margin-bottom: 14px; color: var(--text); display: flex; align-items: center; gap: 8px; }
.section-title::after { content: ''; flex: 1; height: 1px; background: var(--border); }
.quick-links { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 32px; }
.info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; }
@media (max-width: 720px) { .info-grid { grid-template-columns: 1fr; } }
</style>

<div class="page-header">
    <div>
        <h3>Dashboard</h3>
        <div class="subtitle">Selamat datang kembali, <?= htmlspecialchars($_SESSION['user']) ?>! 👋</div>
    </div>
</div>

<!-- Stat Cards -->
<div class="stat-grid">
    <div class="stat-card c1">
        <div class="stat-label">Total User</div>
        <div class="stat-num"><?= $jml_user ?></div>
    </div>
    <div class="stat-card c2">
        <div class="stat-label">Total Berita</div>
        <div class="stat-num"><?= $jml_berita ?></div>
    </div>
    <div class="stat-card c3">
        <div class="stat-label">Total Admin</div>
        <div class="stat-num"><?= $jml_admin ?></div>
    </div>
</div>

<!-- Quick Links -->
<div class="section-title">Akses Cepat</div>
<div class="quick-links">
    <a href="index.php?page=insert_user"   class="btn btn-primary">+ Tambah User</a>
    <a href="index.php?page=insert_berita" class="btn btn-success">+ Tambah Berita</a>
    <a href="index.php?page=user"          class="btn btn-secondary">Kelola User</a>
    <a href="index.php?page=berita"        class="btn btn-secondary">Kelola Berita</a>
</div>

<div class="info-grid">
    <!-- Berita Terbaru -->
    <div>
        <div class="section-title">Berita Terbaru</div>
        <?php $berita_baru = mysqli_query($conn, "SELECT * FROM tb_berita ORDER BY created_at DESC LIMIT 5"); ?>
        <table>
            <thead><tr><th>#</th><th>Judul</th><th>Penulis</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $no = 1; while ($b = mysqli_fetch_assoc($berita_baru)): ?>
            <tr>
                <td style="color:var(--muted);font-family:var(--mono);font-size:12px;"><?= $no++ ?></td>
                <td><?= htmlspecialchars($b['judul']) ?></td>
                <td style="color:var(--muted);font-size:12px;"><?= htmlspecialchars($b['penulis']) ?></td>
                <td>
                    <a href="index.php?page=detail_berita&id=<?= $b['id'] ?>" class="btn btn-success">Detail</a>
                    <a href="index.php?page=edit_berita&id=<?= $b['id'] ?>"   class="btn btn-warning">Edit</a>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- User Terdaftar -->
    <div>
        <div class="section-title">User Terdaftar</div>
        <?php $user_baru = mysqli_query($conn, "SELECT * FROM tb_user ORDER BY id DESC LIMIT 5"); ?>
        <table>
            <thead><tr><th>#</th><th>Nama</th><th>Role</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $no = 1; while ($u = mysqli_fetch_assoc($user_baru)): ?>
            <tr>
                <td style="color:var(--muted);font-family:var(--mono);font-size:12px;"><?= $no++ ?></td>
                <td>
                    <div style="font-weight:500;"><?= htmlspecialchars($u['nama']) ?></div>
                    <div style="font-size:11.5px;color:var(--muted);">@<?= htmlspecialchars($u['username']) ?></div>
                </td>
                <td><span class="badge badge-<?= $u['role'] ?>"><?= $u['role'] ?></span></td>
                <td>
                    <a href="index.php?page=detail_user&id=<?= $u['id'] ?>" class="btn btn-success">Detail</a>
                    <a href="index.php?page=edit_user&id=<?= $u['id'] ?>"   class="btn btn-warning">Edit</a>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>