<?php
include 'connect.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];

mysqli_query($koneksi, "UPDATE TB_Anggota 
SET Nama='$nama', Alamat='$alamat' 
WHERE Id_Anggota='$id'");

header("location:anggota.php?pesan=update");
exit;
?>