<?php
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

$judul = $_POST['judul'];
$penulis = $_POST['penulis'];
$stok = $_POST['stok'];

mysqli_query($conn, "
    INSERT INTO buku (judul, penulis, stok)
    VALUES ('$judul','$penulis','$stok')
");

header("Location: dashboard.php");
