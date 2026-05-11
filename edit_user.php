<?php
include __DIR__ . '/../koneksi.php';
$id  = (int)$_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tb_user WHERE id=$id"));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $role     = $_POST['role'];
    $email    = $_POST['email'];
    if (!empty($_POST['password'])) {
        $password = md5($_POST['password']);
        $sql = "UPDATE tb_user SET nama='$nama', username='$username', password='$password', role='$role', email='$email' WHERE id=$id";
    } else {
        $sql = "UPDATE tb_user SET nama='$nama', username='$username', role='$role', email='$email' WHERE id=$id";
    }
    mysqli_query($conn, $sql);
    header("Location: index.php?page=user&msg=edit"); exit;
}
?>

<div class="page-header">
    <div>
        <h3>Edit User</h3>
        <div class="subtitle">Perbarui data pengguna</div>
    </div>
    <a href="index.php?page=user" class="btn btn-secondary">← Kembali</a>
</div>

<div class="form-card">
    <form method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($row['username']) ?>" required>
        </div>
        <div class="form-group">
            <label>Password Baru <span style="color:var(--muted);font-weight:400;">(kosongkan jika tidak diubah)</span></label>
            <input type="password" name="password" placeholder="Isi hanya jika ingin mengganti">
        </div>
        <div class="form-group">
            <label>Role</label>
            <select name="role">
                <option value="user"  <?= $row['role']=='user'  ? 'selected':'' ?>>User</option>
                <option value="admin" <?= $row['role']=='admin' ? 'selected':'' ?>>Admin</option>
            </select>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
            <a href="index.php?page=user" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>