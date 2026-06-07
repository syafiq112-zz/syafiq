<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['username'])){
    header("location:index.php");
    exit;
}
$buku_terbaru = mysqli_query($koneksi,
"SELECT Judul_Buku FROM TB_buku ORDER BY Id_Buku DESC LIMIT 3");

$anggota_terbaru = mysqli_query($koneksi,
"SELECT Nama FROM TB_Anggota ORDER BY Id_Anggota DESC LIMIT 3");
$data = mysqli_query($koneksi, "SELECT * FROM TB_Peminjaman");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Peminjaman</title>

<style>
body{background:#0d0d0d;color:white;font-family:Arial;padding:20px;}
h2{color:gold;text-shadow:0 0 10px gold;}

table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid gold;padding:10px;text-align:center;}
th{color:gold;}

.btn{padding:5px 10px;border-radius:5px;text-decoration:none;}
.hapus{background:red;color:white;}

.tambah{
background:gold;
color:black;
padding:10px;
text-decoration:none;
border-radius:5px;
}
</style>
</head>

<body>

<h2>📖 Data Peminjaman</h2>

<a href="tambah_peminjaman.php" class="tambah">+ Tambah Peminjaman</a>

<table>
<tr>
<th>ID Peminjaman</th>
<th>ID Anggota</th>
<th>ID Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $d['ID_Peminjaman']; ?></td>
<td><?= $d['ID_Anggota']; ?></td>
<td><?= $d['ID_Buku']; ?></td>
<td><?= $d['Tanggal_Pinjam']; ?></td>
<td><?= $d['Tanggal_Kembali']; ?></td>
<td>
<a href="hapus_peminjaman.php?id=<?= $d['ID_Peminjaman']; ?>" class="btn hapus" onclick="return confirm('Hapus data?')">Hapus</a>
</td>
</tr>
<?php } ?>

</table>

<br>
<a href="admin.php">⬅ Kembali</a>

</body>
</html>