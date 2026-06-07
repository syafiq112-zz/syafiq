<?php
include 'connect.php';

$id = $_GET['id'];

mysqli_query($koneksi,"DELETE FROM TB_Peminjaman WHERE ID_Peminjaman='$id'");

header("location:peminjaman.php");
exit;
?>