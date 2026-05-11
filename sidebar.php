<?php
$current_page = $page ?? '';
$role = $_SESSION['role'] ?? '';
?>
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-mark">A</div>
        <h2>Admin Panel</h2>
        <span>v2.0 · RPL</span>
    </div>

    <nav class="sidebar-nav">
        <?php if ($role == 'admin'): ?>
        <div class="nav-section">Overview</div>
        <a href="index.php?page=dashboard" class="<?= $current_page=='dashboard' ? 'active' : '' ?>">
            <span class="ico">▦</span> Dashboard
        </a>

        <div class="nav-section">Manajemen</div>
        <a href="index.php?page=user" class="<?= $current_page=='user' ? 'active' : '' ?>">
            <span class="ico">◉</span> Data User
        </a>
        <a href="index.php?page=berita" class="<?= $current_page=='berita' ? 'active' : '' ?>">
            <span class="ico">◈</span> Data Berita
        </a>

        <?php else: ?>
        <div class="nav-section">Menu</div>
        <a href="index.php?page=dashboard_user" class="<?= $current_page=='dashboard_user' ? 'active' : '' ?>">
            <span class="ico">▦</span> Dashboard
        </a>
        <a href="index.php?page=detail_berita" class="<?= $current_page=='detail_berita' ? 'active' : '' ?>">
            <span class="ico">◈</span> Berita
        </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <a href="logout.php">
            <span class="ico">⏻</span> Keluar
        </a>
    </div>
</div>