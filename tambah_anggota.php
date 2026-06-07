<?php
session_start();
if(!isset($_SESSION['username'])){
    header("location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>

    <style>
        body{
            margin:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:black;
            font-family:Arial;
        }

        .card{
            background:#0a0a0a;
            padding:40px;
            border-radius:15px;
            width:320px;
            text-align:center;
            box-shadow:0 0 20px gold, 0 0 40px rgba(255,215,0,0.4);
        }

        h2{
            color:gold;
            text-shadow:0 0 10px gold;
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:10px;
            margin:10px 0;
            border:none;
            border-radius:5px;
            background:#111;
            color:white;
            box-shadow:0 0 5px gold;
        }

        input:focus{
            box-shadow:0 0 10px gold, 0 0 20px gold;
            outline:none;
        }

        .btn{
            width:100%;
            padding:10px;
            margin-top:10px;
            border:none;
            border-radius:5px;
            font-weight:bold;
            cursor:pointer;
        }

        .simpan{
            background:gold;
            color:black;
            box-shadow:0 0 10px gold;
        }

        .simpan:hover{
            box-shadow:0 0 20px gold, 0 0 40px gold;
        }

        .back{
            display:block;
            margin-top:10px;
            text-decoration:none;
            color:#aaa;
        }
    </style>
</head>

<body>

<div class="card">

<h2>Tambah Anggota</h2>

<form method="post" action="proses_tambah.php" enctype="multipart/form-data">
    <input type="text" name="id" placeholder="ID Anggota (contoh: A004)" required>

    <input type="text" name="nama" placeholder="Nama" required>

    <input type="text" name="alamat" placeholder="Alamat" required>
    <input type="file" name="foto" accept="image/*" required>
    
    <button type="submit" class="btn simpan">SIMPAN</button>
</form>

<a href="anggota.php" class="back">⬅ Kembali</a>

</div>

</body>
</html>