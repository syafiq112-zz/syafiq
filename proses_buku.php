<?php
include 'connect.php';

$id = $_POST['id'];
$judul = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$tahun = $_POST['tahun'];

/* Upload Cover */
$cover = $_FILES['cover']['name'];
$tmp = $_FILES['cover']['tmp_name'];

move_uploaded_file($tmp, "gambar/".$cover);

mysqli_query($koneksi,"INSERT INTO TB_buku
(Id_Buku, Judul_Buku, Pengarang, Tahun, cover)
VALUES
('$id','$judul','$pengarang','$tahun','$cover')");

header("location:buku.php");
exit;
?>