<?php
include __DIR__ . '/../koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    $role     = $_POST['role'];
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    mysqli_query($conn, "INSERT INTO tb_user (nama, username, password, role, email) VALUES ('$nama','$username','$password','$role','$email')");
    header("Location: index.php?page=user&msg=tambah"); exit;
}
?>

<div class="page-header">
    <div>
        <h3>Tambah User</h3>
        <div class="subtitle">Buat akun pengguna baru</div>
    </div>
    <a href="index.php?page=user" class="btn btn-secondary">← Kembali</a>
</div>

<div class="form-card">
    <form method="POST" action="index.php?page=insert_user">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Nama lengkap" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Username unik" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Min. 6 karakter" required>
        </div>
        <div class="form-group">
            <label>Role</label>
            <select name="role">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="email@contoh.com">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan User</button>
            <a href="index.php?page=user" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>