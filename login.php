<?php
session_start();
if (isset($_SESSION['user'])) { header("Location: index.php"); exit; }
include 'koneksi.php';
/** @var \mysqli $conn */
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = md5(trim($_POST['password']));
    $sql    = "SELECT * FROM tb_user WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user']     = $row['nama'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role']     = $row['role'];
        $_SESSION['id']       = $row['id'];
        header("Location: index.php"); exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Admin Panel</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root {
    --bg: #0d0f14; --surface: #151820; --surface2: #1c2030;
    --border: #252a38; --accent: #00e5b0; --accent2: #00aaff;
    --danger: #ff4b6e; --text: #e8ecf4; --muted: #6b7592;
    --font: 'Sora', sans-serif; --mono: 'JetBrains Mono', monospace;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: var(--font);
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    /* subtle grid pattern */
    background-image:
        linear-gradient(rgba(0,229,176,.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,229,176,.03) 1px, transparent 1px);
    background-size: 40px 40px;
}

.login-wrap {
    display: flex;
    width: 820px;
    max-width: 95vw;
    min-height: 480px;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--border);
    box-shadow: 0 24px 80px rgba(0,0,0,.5);
}

.login-left {
    flex: 1;
    background: linear-gradient(145deg, #0a1628, #0d1f1a);
    padding: 48px 44px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.login-left::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 220px; height: 220px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(0,229,176,.14) 0%, transparent 70%);
}

.login-left::after {
    content: '';
    position: absolute;
    bottom: -80px; left: -40px;
    width: 280px; height: 280px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(0,170,255,.1) 0%, transparent 70%);
}

.login-left .brand { position: relative; z-index: 1; }
.logo-mark {
    width: 48px; height: 48px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 20px; color: #000;
    margin-bottom: 18px;
}
.login-left h1 { font-size: 26px; font-weight: 700; margin-bottom: 10px; }
.login-left p { font-size: 13.5px; color: var(--muted); line-height: 1.6; max-width: 260px; }

.features { margin-top: 36px; display: flex; flex-direction: column; gap: 14px; position: relative; z-index: 1; }
.feat-item { display: flex; align-items: center; gap: 12px; font-size: 13px; color: #8a93b2; }
.feat-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--accent); flex-shrink: 0; }

.login-right {
    width: 360px;
    background: var(--surface);
    padding: 48px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.login-right h2 { font-size: 20px; font-weight: 700; margin-bottom: 6px; }
.login-right .hint { font-size: 13px; color: var(--muted); margin-bottom: 28px; }

.form-group { margin-bottom: 16px; }
label { font-size: 11.5px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; display: block; margin-bottom: 7px; }
input { width: 100%; padding: 11px 14px; background: var(--surface2); border: 1px solid var(--border); border-radius: 8px; color: var(--text); font-size: 14px; font-family: var(--font); transition: border-color .18s, box-shadow .18s; outline: none; }
input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(0,229,176,.1); }

.btn-login {
    width: 100%; padding: 12px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    color: #000; border: none; border-radius: 8px;
    font-size: 14px; font-weight: 700; font-family: var(--font);
    cursor: pointer; margin-top: 8px;
    transition: opacity .18s;
}
.btn-login:hover { opacity: .88; }

.error-box {
    background: rgba(255,75,110,.1); color: var(--danger);
    border: 1px solid rgba(255,75,110,.22);
    padding: 10px 14px; border-radius: 8px;
    font-size: 13px; margin-bottom: 18px;
}

.reg-link { text-align: center; margin-top: 20px; font-size: 13px; color: var(--muted); }
.reg-link a { color: var(--accent); text-decoration: none; font-weight: 600; }
.reg-link a:hover { text-decoration: underline; }

@media (max-width: 640px) {
    .login-left { display: none; }
    .login-wrap { width: 100%; border-radius: 0; }
    .login-right { width: 100%; }
}
</style>
</head>
<body>
<div class="login-wrap">
    <div class="login-left">
        <div class="brand">
            <div class="logo-mark">A</div>
            <h1>Admin Panel</h1>
            <p>Kelola pengguna dan konten berita dengan mudah dan efisien.</p>
        </div>
        <div class="features">
            <div class="feat-item"><div class="feat-dot"></div> Manajemen pengguna & role</div>
            <div class="feat-item"><div class="feat-dot"></div> Kelola & publikasikan berita</div>
            <div class="feat-item"><div class="feat-dot"></div> Dashboard statistik real-time</div>
        </div>
    </div>
    <div class="login-right">
        <h2>Selamat datang</h2>
        <p class="hint">Masuk ke akun Anda untuk melanjutkan</p>

        <?php if ($error): ?>
        <div class="error-box"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">Masuk →</button>
        </form>

        <div class="reg-link">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>
    </div>
</div>
</body>
</html>