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
<title>Tambah Buku</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    height:100vh;
    background:#0d0d0d;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
}

/* CARD */
.card{
    background:rgba(255,255,255,0.05);
    padding:40px;
    border-radius:15px;
    box-shadow:0 0 30px rgba(255,215,0,0.2);
    width:350px;
    text-align:center;
    backdrop-filter:blur(10px);
}

/* TITLE */
h2{
    color:gold;
    margin-bottom:20px;
    text-shadow:0 0 10px gold;
}

/* INPUT */
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:8px;
    outline:none;
    background:rgba(255,255,255,0.1);
    color:white;
}

input::placeholder{
    color:#ccc;
}

/* BUTTON */
.btn{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:8px;
    background:gold;
    color:black;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
    box-shadow:0 0 10px gold;
}

.btn:hover{
    background:#ffd700;
    box-shadow:0 0 20px gold;
}

/* BACK */
.back{
    display:block;
    margin-top:15px;
    color:gold;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="card">
    <h2>📚 Tambah Buku</h2>

    <form method="post" action="proses_buku.php" enctype="multipart/form-data">
        <input type="text" name="id" placeholder="ID Buku (contoh: B004)" required>
        <input type="text" name="judul" placeholder="Judul Buku" required>
        <input type="text" name="pengarang" placeholder="Pengarang" required>
        <input type="number" name="tahun" placeholder="Tahun" required>
        <input type="file" name="cover" accept="gambar/*" required>

        <button type="submit" class="btn">SIMPAN</button>
    </form>

    <a href="buku.php" class="back">⬅ Kembali</a>
</div>

</body>
</html>