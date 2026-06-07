<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['username'])){
    header("location:index.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM TB_Anggota");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>

    <style>
        body{
            font-family:Arial;
            background:black;
            color:white;
            padding:20px;
        }

        h2{
            color:gold;
            text-shadow:0 0 10px gold;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }
        .foto{
            width:130px;
            height:130px;
            object-fit:cover;
            border-radius:50%;
            border:2px solid gold;
            box-shadow:0 0 10px gold;
        }
        th, td{
            padding:10px;
            border:1px solid gold;
            text-align:center;
        }

        th{
            background:#111;
            color:gold;
        }

        tr:nth-child(even){
            background:#1a1a1a;
        }

        .btn{
            padding:5px 10px;
            text-decoration:none;
            border-radius:5px;
            font-size:12px;
        }

        .edit{
            background:gold;
            color:black;
        }

        .hapus{
            background:red;
            color:white;
        }

        .tambah{
            display:inline-block;
            margin-bottom:10px;
            padding:10px;
            background:gold;
            color:black;
            text-decoration:none;
            border-radius:5px;
            box-shadow:0 0 10px gold;
        }
    </style>
</head>

<body>

<h2>📚 Data Anggota</h2>

<a href="tambah_anggota.php" class="tambah">+ Tambah Anggota</a>

<table>
<tr>
    <th>ID</th>
    <th>Foto</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_assoc($data)){ ?>
<tr>
<tr>
    <td><?= $d['Id_Anggota']; ?></td>

    <td>
        <img src="foto_anggota/<?= $d['Foto']; ?>" class="foto">
    </td>

    <td><?= $d['Nama']; ?></td>
    <td><?= $d['Alamat']; ?></td>
    <td>
        <a href="edit_anggota.php?id=<?= $d['Id_Anggota']; ?>" class="btn edit">Edit</a>
        <a href="hapus_anggota.php?id=<?= $d['Id_Anggota']; ?>" class="btn hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="admin.php">⬅ Kembali</a>

</body>
</html>