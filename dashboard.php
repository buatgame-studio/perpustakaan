<?php
include 'koneksi.php';

// ================== CEK LOGIN ==================
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// ================== PENCARIAN ==================
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$data = mysqli_query(
    $conn,
    "SELECT * FROM buku WHERE judul LIKE '%$cari%' ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Perpustakaan</title>
</head>
<body>

<!-- ================== MENU ================== -->
<?php if ($_SESSION['role'] == 'admin'): ?>
    <h2>📊 Dashboard Admin</h2>
    <ul>
        <li><a href="dashboard.php">📚 Kelola Buku</a></li>
        <li><a href="kelola_anggota.php">👤 Kelola Anggota</a></li>
        <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
    <hr>

    <!-- ========== FORM TAMBAH BUKU (ADMIN) ========== -->
    <h3>➕ Tambah Buku</h3>
    <form method="post" action="tambah_buku.php">
        <input type="text" name="judul" placeholder="Judul Buku" required>
        <input type="text" name="penulis" placeholder="Penulis" required>
        <input type="number" name="stok" placeholder="Stok" required min="1">
        <button type="submit">Tambah</button>
    </form>
    <hr>

<?php else: ?>
    <h2>📖 Dashboard User</h2>
    <ul>
        <li><a href="dashboard.php">Daftar Buku</a></li>
        <li><a href="pinjaman_saya.php">Pinjaman Saya</a></li>
        <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
    <hr>
<?php endif; ?>

<!-- ================== DAFTAR BUKU ================== -->
<h3>📚 Daftar Buku</h3>

<form method="get">
    <input name="cari" placeholder="Cari judul buku" value="<?= htmlspecialchars($cari) ?>">
    <button type="submit">Cari</button>
</form>

<br>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php if (mysqli_num_rows($data) == 0): ?>
<tr>
    <td colspan="4" align="center">Data buku tidak ditemukan</td>
</tr>
<?php endif; ?>

<?php while ($b = mysqli_fetch_assoc($data)) : ?>
<tr>
    <td><?= htmlspecialchars($b['judul']) ?></td>
    <td><?= htmlspecialchars($b['penulis']) ?></td>
    <td align="center"><?= $b['stok'] ?></td>
    <td align="center">

        <!-- USER PINJAM -->
        <?php if ($_SESSION['role'] == 'user' && $b['stok'] > 0): ?>
            <a href="pinjam.php?id=<?= $b['id'] ?>">Pinjam</a>
        <?php elseif ($_SESSION['role'] == 'user'): ?>
            Stok Habis
        <?php endif; ?>

        <!-- ADMIN AKSI -->
        <?php if ($_SESSION['role'] == 'admin'): ?>
            <a href="edit_buku.php?id=<?= $b['id'] ?>">Edit</a> |
            <a href="hapus_buku.php?id=<?= $b['id'] ?>"
               onclick="return confirm('Yakin hapus buku ini?')">Hapus</a>
        <?php endif; ?>

    </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
