<?php
include 'koneksi.php';
$id = $_GET['id'];
$buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'"));

if (isset($_POST['update'])) {
    mysqli_query($conn, "
        UPDATE buku SET 
        judul='$_POST[judul]', 
        penulis='$_POST[penulis]', 
        stok='$_POST[stok]'
        WHERE id='$id'
    ");
    header("Location: dashboard.php");
}
?>

<form method="post">
    <input name="judul" value="<?= $buku['judul'] ?>">
    <input name="penulis" value="<?= $buku['penulis'] ?>">
    <input name="stok" value="<?= $buku['stok'] ?>">
    <button name="update">Update</button>
</form>
