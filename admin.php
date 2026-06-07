<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['username']) || $_SESSION['username']==""){
    header("location:index.php");
    exit;
}

$jml_buku = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM TB_buku"));
$jml_anggota = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM TB_Anggota"));
$jml_pinjam = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM TB_Peminjaman"));

$buku_terbaru = mysqli_query(
    $koneksi,
    "SELECT Judul_Buku FROM TB_buku ORDER BY Id_Buku DESC LIMIT 3"
);

$anggota_terbaru = mysqli_query(
    $koneksi,
    "SELECT Nama FROM TB_Anggota ORDER BY Id_Anggota DESC LIMIT 3"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body{
            height:100vh;
            background:black;
            background-image: radial-gradient(gold 1px, transparent 1px);
            background-size: 40px 40px;
            color:white;
            animation:moveBg 10s linear infinite;
        }

        @keyframes moveBg{
            from{ background-position:0 0; }
            to{ background-position:40px 40px; }
        }

        /* 🔥 LOADING PREMIUM */
        .loader{
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:radial-gradient(circle, #000, #0a0a0a);
            display:flex;
            justify-content:center;
            align-items:center;
            flex-direction:column;
            z-index:9999;
            transition:opacity 0.6s ease, visibility 0.6s;
        }

        .loader.hide{
            opacity:0;
            visibility:hidden;
        }

        .loader h1{
            color:gold;
            margin-bottom:20px;
            text-shadow:0 0 10px gold, 0 0 20px gold;
            animation:fadeText 1.5s infinite alternate;
        }

        @keyframes fadeText{
            from{ opacity:0.6; }
            to{ opacity:1; }
        }

        .spinner{
            width:50px;
            height:50px;
            border:4px solid rgba(255,215,0,0.2);
            border-top:4px solid gold;
            border-radius:50%;
            animation:spin 1s linear infinite;
            margin-bottom:20px;
        }

        @keyframes spin{
            to{ transform:rotate(360deg); }
        }

        .loading-bar{
            width:200px;
            height:5px;
            background:#111;
            border-radius:10px;
            overflow:hidden;
        }

        .loading-bar span{
            display:block;
            height:100%;
            width:0;
            background:gold;
            animation:loading 2s ease forwards;
        }

        @keyframes loading{
            from{ width:0; }
            to{ width:100%; }
        }

        /* NAVBAR */
        .navbar{
            display:flex;
            justify-content:space-between;
            padding:15px 30px;
            background:#0a0a0a;
            box-shadow:0 0 10px gold;
        }
        .quote{
        margin:15px 0;
        padding:12px;
        background:rgba(255,215,0,0.1);
        border-left:4px solid gold;
        border-radius:8px;
        font-style:italic;
        color:#ddd;
        }
        .layout{
            display:flex;
            justify-content:center;
            align-items:center;
            gap:40px;
            height:calc(100vh - 70px);
        }

        .side-card{
            width:250px;
            background:#0a0a0a;
            padding:20px;
            border-radius:15px;
            box-shadow:0 0 15px gold;
        }

        .side-card h3{
            color:gold;
            margin-bottom:15px;
            text-align:center;
        }

        .side-card ul{
            list-style:none;
        }

        .side-card li{
            padding:10px;
            margin:8px 0;
            background:rgba(255,215,0,0.1);
            border-radius:8px;
        }
                .navbar span{
            color:gold;
            text-shadow:0 0 10px gold;
        }

        .navbar a{
            text-decoration:none;
            color:black;
            background:gold;
            padding:8px 15px;
            border-radius:6px;
            font-weight:bold;
            box-shadow:0 0 10px gold;
        }

        .container{
            display:flex;
            justify-content:center;
            align-items:center;
            height:calc(100vh - 70px);
        }

        .card{
            background:#0a0a0a;
            padding:40px;
            border-radius:15px;
            box-shadow:0 0 20px gold, 0 0 40px rgba(255,215,0,0.4);
            text-align:center;
            width:350px;
            animation:fadeIn 0.8s ease;
            transition:0.3s;
        }

        .card:hover{
            transform:scale(1.03);
            box-shadow:0 0 30px gold, 0 0 60px rgba(255,215,0,0.6);
        }

        @keyframes fadeIn{
            from{
                opacity:0;
                transform:translateY(30px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        .card h1{
            color:gold;
            text-shadow:0 0 10px gold;
        }

        .stats{
            text-align:left;
            margin:20px 0;
            padding:10px;
            background:rgba(255,215,0,0.1);
            border-radius:10px;
        }

        .btn{
            display:block;
            margin:10px 0;
            padding:12px;
            background:gold;
            color:black;
            text-decoration:none;
            border-radius:8px;
            font-weight:bold;
            box-shadow:0 0 10px gold;
            transition:0.2s;
            position:relative;
            overflow:hidden;
        }

        .btn:hover{
            box-shadow:0 0 20px gold, 0 0 40px gold;
        }

        .btn:active{
            transform:scale(0.92);
        }

        /* RIPPLE */
        .ripple{
            position:absolute;
            width:10px;
            height:10px;
            background:rgba(255,255,255,0.5);
            border-radius:50%;
            transform:scale(0);
            animation:rippleEffect 0.5s linear;
        }

        @keyframes rippleEffect{
            to{
                transform:scale(15);
                opacity:0;
            }
        }
    </style>
</head>

<body>

<!-- LOADING -->
<div class="loader" id="loader">
    <h1>📚 SmartLibrary</h1>
    <div class="spinner"></div>
    <div class="loading-bar"><span></span></div>
</div>

<div class="navbar">
    <div>📚 <span>SmartLibrary</span></div>
    <div>
        Halo, <?php echo $_SESSION['username']; ?> 
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="layout">

    <!-- KIRI -->
    <div class="side-card">
        <h3>📚 Buku Terbaru</h3>

        <ul>
        <?php while($b = mysqli_fetch_assoc($buku_terbaru)){ ?>
            <li><?= $b['Judul_Buku']; ?></li>
        <?php } ?>
        </ul>
    </div>

    <!-- TENGAH -->
    <div class="card">
        <h1>Welcome 👋</h1>
        <p>Apakabar <b><?php echo $_SESSION['username']; ?></b></p>
        <div class="quote">
    📚 "Membaca adalah jendela dunia."
</div>

        <div class="stats">
            <p>📚 Total Buku: <b><?php echo $jml_buku; ?></b></p>
            <p>👤 Total Anggota: <b><?php echo $jml_anggota; ?></b></p>
            <p>📖 Total Peminjaman: <b><?php echo $jml_pinjam; ?></b></p>
        </div>

        <a href="peminjaman.php" class="btn">📖 Data Peminjaman</a>
        <a href="buku.php" class="btn">📚 Kelola Buku</a>
        <a href="anggota.php" class="btn">👤 Data Anggota</a>
        </div>

    <!-- KANAN -->
    <div class="side-card">
        <h3>👤 Anggota Terbaru</h3>

        <ul>
        <?php while($a = mysqli_fetch_assoc($anggota_terbaru)){ ?>
            <li><?= $a['Nama']; ?></li>
        <?php } ?>
        </ul>
    </div>

</div>

<script>
/* LOADING FADE */
window.onload = function(){
    setTimeout(()=>{
        document.getElementById("loader").classList.add("hide");
    },2000);
}

/* RIPPLE */
document.querySelectorAll('.btn').forEach(btn=>{
    btn.addEventListener('click',function(e){
        let x = e.clientX - this.offsetLeft;
        let y = e.clientY - this.offsetTop;

        let ripple = document.createElement('span');
        ripple.classList.add('ripple');
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';

        this.appendChild(ripple);

        setTimeout(()=> ripple.remove(),500);
    });
});
</script>

</body>
</html>