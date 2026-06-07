<?php
include 'connect.php';

$id_peminjaman = $_POST['id_peminjaman'];
$id_anggota = $_POST['id_anggota'];
$id_buku = $_POST['id_buku'];
$tgl_pinjam = $_POST['tgl_pinjam'];
$tgl_kembali = $_POST['tgl_kembali'];

mysqli_query($koneksi,"INSERT INTO TB_Peminjaman 
(ID_Peminjaman, ID_Anggota, ID_Buku, Tanggal_Pinjam, Tanggal_Kembali)
VALUES 
('$id_peminjaman','$id_anggota','$id_buku','$tgl_pinjam','$tgl_kembali')");

header("location:peminjaman.php");
exit;
?>