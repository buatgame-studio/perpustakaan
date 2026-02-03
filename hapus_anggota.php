<?php
include 'koneksi.php';
include 'cek_admin.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
header("Location: kelola_anggota.php");
exit;
