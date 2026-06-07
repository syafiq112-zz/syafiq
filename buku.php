<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['username'])){
    header("location:index.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM TB_buku");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Buku</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:#0d0d0d;
    color:white;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 30px;
    background:rgba(0,0,0,0.8);
    border-bottom:1px solid gold;
}

.navbar h2{
    color:gold;
    text-shadow:0 0 10px gold;
}

.navbar a{
    text-decoration:none;
    color:black;
    background:gold;
    padding:8px 15px;
    border-radius:6px;
}

/* CONTAINER */
.container{
    padding:30px;
}

/* BUTTON TAMBAH */
.tambah{
    display:inline-block;
    margin-bottom:20px;
    padding:10px 20px;
    background:gold;
    color:black;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    box-shadow:0 0 10px gold;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:rgba(255,255,255,0.05);
    border-radius:10px;
    overflow:hidden;
}
.cover{
    width:120px;
    height:160px;
    object-fit:cover;
    border-radius:8px;
    box-shadow:0 0 15px gold;
}
th, td{
    padding:15px;
    text-align:center;
}

th{
    background:rgba(255,215,0,0.2);
    color:gold;
}

tr{
    border-bottom:1px solid rgba(255,255,255,0.1);
}

tr:hover{
    background:rgba(255,255,255,0.1);
}

/* BUTTON */
.btn{
    padding:5px 10px;
    border-radius:5px;
    text-decoration:none;
    font-size:14px;
}

.edit{
    background:gold;
    color:black;
}

.hapus{
    background:red;
    color:white;
}

/* BACK */
.back{
    display:inline-block;
    margin-top:20px;
    color:gold;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="navbar">
    <h2>📚 Data Buku</h2>
    <a href="admin.php">⬅ Dashboard</a>
</div>

<div class="container">

<a href="tambah_buku.php" class="tambah">+ Tambah Buku</a>

<table>
<tr>
    <tr>
    <th>ID</th>
    <th>Cover</th>
    <th>Judul Buku</th>
    <th>Pengarang</th>
    <th>Tahun</th>
    <th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $d['Id_Buku']; ?></td>

    <td>
        <img src="gambar/<?= $d['cover']; ?>" class="cover">
    </td>

    <td><?= $d['Judul_Buku']; ?></td>
    <td><?= $d['Pengarang']; ?></td>
    <td><?= $d['Tahun']; ?></td>
    <td>
        <a href="edit_buku.php?id=<?= $d['Id_Buku']; ?>" class="btn edit">✏️ Edit</a>
        <a href="hapus_buku.php?id=<?= $d['Id_Buku']; ?>" class="btn hapus" onclick="return confirm('Yakin hapus?')">❌ Hapus</a>
    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>