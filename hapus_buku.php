<?php
include 'connect.php';

$id = $_GET['id'];

mysqli_query($koneksi,"DELETE FROM TB_buku WHERE Id_Buku='$id'");

header("location:buku.php");
exit;                                                                                                                                                                 
?>