<?php
include 'koneksi.php';
include 'cek_admin.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    mysqli_query($conn, "
        INSERT INTO users (nama, username, password, role)
        VALUES ('$nama','$username','$password','$role')
    ");
    header("Location: kelola_anggota.php");
    exit;
}
?>

<h2>Tambah Anggota</h2>

<form method="post">
    <input name="nama" placeholder="Nama" required><br>
    <input name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>

    <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select><br><br>

    <button name="simpan">Simpan</button>
</form>
