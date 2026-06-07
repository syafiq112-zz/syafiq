<?php
include 'connect.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];

/* Upload Foto */
$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp, "foto_anggota/".$foto);

$query = "INSERT INTO TB_Anggota
(Id_Anggota, Nama, Alamat, Foto)
VALUES
('$id','$nama','$alamat','$foto')";

mysqli_query($koneksi, $query);

header("location:anggota.php");
exit;
?>