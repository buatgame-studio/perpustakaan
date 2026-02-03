<?php
include 'koneksi.php';
include 'cek_admin.php';

$data = mysqli_query($conn, "SELECT * FROM users ORDER BY role DESC");
?>

<h2>Kelola Anggota</h2>

<a href="tambah_anggota.php">➕ Tambah Anggota</a>
<br><br>

<table border="1" width="100%">
<tr>
    <th>Nama</th>
    <th>Username</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

<?php while ($u = mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $u['nama'] ?></td>
    <td><?= $u['username'] ?></td>
    <td><?= $u['role'] ?></td>
    <td>
        <a href="edit_anggota.php?id=<?= $u['id'] ?>">Edit</a> |
        <a href="hapus_anggota.php?id=<?= $u['id'] ?>" 
           onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
