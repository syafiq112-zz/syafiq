<?php
include 'connect.php';

$id = $_POST['id'];
$judul = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$tahun = $_POST['tahun'];

mysqli_query($koneksi,"UPDATE TB_buku SET
Judul_Buku='$judul',
Pengarang='$pengarang',
Tahun='$tahun'
WHERE Id_Buku='$id'");

header("location:buku.php");
exit;
?>