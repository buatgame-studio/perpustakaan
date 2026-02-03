<?php
include 'koneksi.php';
include 'cek_admin.php';

$id = $_GET['id'];
$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$id'"));

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    mysqli_query($conn, "
        UPDATE users SET
        nama='$nama',
        username='$username',
        role='$role'
        WHERE id='$id'
    ");
    header("Location: kelola_anggota.php");
    exit;
}
?>

<h2>Edit Anggota</h2>

<form method="post">
    <input name="nama" value="<?= $u['nama'] ?>" required><br>
    <input name="username" value="<?= $u['username'] ?>" required><br>

    <select name="role">
        <option value="user" <?= $u['role']=='user'?'selected':'' ?>>User</option>
        <option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Admin</option>
    </select><br><br>

    <button name="update">Update</button>
</form>
