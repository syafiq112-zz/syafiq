<?php
include 'connect.php';

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM TB_Anggota WHERE Id_Anggota='$id'");

header("location:anggota.php");
?>