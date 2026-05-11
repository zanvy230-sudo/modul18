<?php
session_start();
if (isset($_SESSION['user'])) { header("Location: index.php"); exit; }
include 'koneksi.php';
/** @var \mysqli $conn */
$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $konfirm  = trim($_POST['konfirm']);
    $email    = trim($_POST['email']);
    if (empty($nama) || empty($username) || empty($password) || empty($email)) {
        $error = "Semua field wajib diisi!";
    } elseif ($password !== $konfirm) {
        $error = "Password dan konfirmasi password tidak sama!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $cek = mysqli_query($conn, "SELECT id FROM tb_user WHERE username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan, pilih username lain!";
        } else {
            $pass_md5 = md5($password);
            $sql = "INSERT INTO tb_user (nama, username, password, role, email) VALUES ('$nama','$username','$pass_md5','user','$email')";
            if (mysqli_query($conn, $sql)) {
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Registrasi gagal, coba lagi!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar — Admin Panel</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root {
    --bg: #0d0f14; --surface: #151820; --surface2: #1c2030;
    --border: #252a38; --accent: #00e5b0; --accent2: #00aaff;
    --danger: #ff4b6e; --text: #e8ecf4; --muted: #6b7592;
    --font: 'Sora', sans-serif;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: var(--font); background: var(--bg); color: var(--text);
    min-height: 100vh; display: flex; align-items: center; justify-content: center;
    background-image: linear-gradient(rgba(0,229,176,.03) 1px, transparent 1px), linear-gradient(90deg, rgba(0,229,176,.03) 1px, transparent 1px);
    background-size: 40px 40px;
    padding: 24px;
}
.box {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: 16px; padding: 40px 44px; width: 440px; max-width: 100%;
    box-shadow: 0 24px 60px rgba(0,0,0,.4);
}
.box-header { text-align: center; margin-bottom: 28px; }
.logo-mark { width: 42px; height: 42px; background: linear-gradient(135deg, var(--accent), var(--accent2)); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; color: #000; margin: 0 auto 14px; }
.box-header h2 { font-size: 20px; font-weight: 700; }
.box-header p { font-size: 13px; color: var(--muted); margin-top: 4px; }
.form-group { margin-bottom: 15px; }
label { font-size: 11.5px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; display: block; margin-bottom: 7px; }
input { width: 100%; padding: 10px 14px; background: var(--surface2); border: 1px solid var(--border); border-radius: 8px; color: var(--text); font-size: 14px; font-family: var(--font); transition: border-color .18s, box-shadow .18s; outline: none; }
input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(0,229,176,.1); }
.btn-reg { width: 100%; padding: 12px; background: linear-gradient(135deg, var(--accent), var(--accent2)); color: #000; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; font-family: var(--font); cursor: pointer; margin-top: 6px; transition: opacity .18s; }
.btn-reg:hover { opacity: .88; }
.alert { padding: 11px 14px; border-radius: 8px; font-size: 13px; font-weight: 500; margin-bottom: 18px; }
.alert-success { background: rgba(0,229,176,.1); color: var(--accent); border: 1px solid rgba(0,229,176,.2); }
.alert-danger  { background: rgba(255,75,110,.1); color: var(--danger);  border: 1px solid rgba(255,75,110,.2); }
.login-link { text-align: center; margin-top: 20px; font-size: 13px; color: var(--muted); }
.login-link a { color: var(--accent); text-decoration: none; font-weight: 600; }
.login-link a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="box">
    <div class="box-header">
        <div class="logo-mark">A</div>
        <h2>Buat Akun Baru</h2>
        <p>Isi data di bawah untuk mendaftar</p>
    </div>

    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" placeholder="Nama lengkap Anda" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" placeholder="Pilih username unik" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="email@contoh.com" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Min. 6 karakter" required>
        </div>
        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="konfirm" placeholder="Ulangi password" required>
        </div>
        <button type="submit" class="btn-reg">Daftar Sekarang →</button>
    </form>
    <?php endif; ?>

    <div class="login-link">Sudah punya akun? <a href="login.php">Login di sini</a></div>
</div>
</body>
</html>