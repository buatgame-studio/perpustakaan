<?php
include 'koneksi.php';
$id = $_GET['id'];

$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT buku_id FROM peminjaman WHERE id='$id'"));

mysqli_query($conn, "
UPDATE peminjaman 
SET status='dikembalikan', tanggal_kembali=CURDATE()
WHERE id='$id'
");

mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id='{$p['buku_id']}'");

header("Location: pinjaman_saya.php");
