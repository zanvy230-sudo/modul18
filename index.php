<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];

if ($role == 'admin') {
    $allowed = ['dashboard', 'user', 'berita',
                'insert_user', 'edit_user', 'detail_user',
                'insert_berita', 'edit_berita', 'detail_berita'];
    $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
} else {
    $allowed = ['dashboard_user', 'detail_berita'];
    $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard_user';
}

if (!in_array($page, $allowed)) {
    $page = ($role == 'admin') ? 'dashboard' : 'dashboard_user';
}

$page_titles = [
    'dashboard'      => 'Dashboard',
    'dashboard_user' => 'Dashboard',
    'user'           => 'Manajemen User',
    'berita'         => 'Manajemen Berita',
    'insert_user'    => 'Tambah User',
    'edit_user'      => 'Edit User',
    'detail_user'    => 'Detail User',
    'insert_berita'  => 'Tambah Berita',
    'edit_berita'    => 'Edit Berita',
    'detail_berita'  => 'Detail Berita',
];
$page_title = $page_titles[$page] ?? 'Admin Panel';
?>
<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<div class="main">
    <div class="topbar">
        <div class="topbar-left">
            Admin Panel / <span><?= htmlspecialchars($page_title) ?></span>
        </div>
        <div class="topbar-user">
            <div class="avatar"><?= strtoupper(substr($_SESSION['user'], 0, 1)) ?></div>
            <div>
                <div style="font-weight:600; color:#e8ecf4; font-size:13px;"><?= htmlspecialchars($_SESSION['user']) ?></div>
                <div style="font-size:11px;"><?= $_SESSION['role'] ?></div>
            </div>
        </div>
    </div>

    <div class="content">
        <?php include "pages/$page.php"; ?>
    </div>
    <?php include 'templates/footer.php'; ?>
</div>