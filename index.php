<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:black;
            background-image: radial-gradient(gold 1px, transparent 1px);
            background-size:40px 40px;
            animation:moveBg 10s linear infinite;
            color:white;
        }

        @keyframes moveBg{
            from{background-position:0 0;}
            to{background-position:40px 40px;}
        }

        /* CARD LOGIN */
        .login-box{
            background:rgba(10,10,10,0.9);
            padding:40px;
            border-radius:15px;
            width:330px;
            text-align:center;
            box-shadow:0 0 20px gold, 0 0 50px rgba(255,215,0,0.4);
            animation:fadeIn 0.8s ease;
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

        /* TITLE */
        h2{
            color:gold;
            text-shadow:0 0 10px gold, 0 0 20px gold;
            margin-bottom:10px;
        }

        .subtitle{
            font-size:13px;
            color:#aaa;
            margin-bottom:20px;
        }

        /* ALERT */
        .alert{
            padding:10px;
            border-radius:6px;
            margin-bottom:15px;
            font-size:13px;
        }

        .error{
            background:#330000;
            color:#ff4d4d;
            box-shadow:0 0 10px red;
        }

        .success{
            background:#003300;
            color:#00ff99;
            box-shadow:0 0 10px #00ff99;
        }

        .warning{
            background:#333300;
            color:gold;
            box-shadow:0 0 10px gold;
        }

        /* INPUT */
        input{
            width:100%;
            padding:12px;
            margin:10px 0;
            border:none;
            border-radius:6px;
            background:#111;
            color:white;
            outline:none;
            box-shadow:0 0 5px gold;
            transition:0.3s;
        }

        input:focus{
            box-shadow:0 0 15px gold, 0 0 30px gold;
        }

        /* BUTTON */
        button{
            width:100%;
            padding:12px;
            margin-top:10px;
            border:none;
            border-radius:6px;
            background:gold;
            color:black;
            font-weight:bold;
            cursor:pointer;
            box-shadow:0 0 10px gold;
            transition:0.2s;
            position:relative;
            overflow:hidden;
        }

        button:hover{
            box-shadow:0 0 20px gold, 0 0 40px gold;
        }

        button:active{
            transform:scale(0.95);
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

        /* FOOTER */
        .footer{
            margin-top:15px;
            font-size:12px;
            color:#888;
        }
        .credit{
    position:fixed;
    bottom:10px;
    right:15px;
    font-size:12px;
    color:gold;
    text-shadow:0 0 5px gold;
    opacity:0.7;
    transition:0.3s;
}

.credit:hover{
    opacity:1;
    text-shadow:0 0 10px gold, 0 0 20px gold;
}
    </style>
</head>

<body>
<div class="credit">
    Muhammad Syafiq Qolby | NIM: 701250231
</div>
<div class="login-box">

    <h2>📚 Login Admin</h2>
    <div class="subtitle">Silakan masuk ke sistem</div>

    <?php
    if(isset($_GET['pesan'])){
        if($_GET['pesan']=="gagal"){
            echo "<div class='alert error'>❌ Username atau Password salah</div>";
        }elseif($_GET['pesan']=="logout"){
            echo "<div class='alert success'>✅ Berhasil logout</div>";
        }elseif($_GET['pesan']=="belum_login"){
            echo "<div class='alert warning'>⚠️ Harus login dulu</div>";
        }
    }
    ?>

    <form method="post" action="cek_login.php">
        <input type="text" name="username" placeholder="👤 Username"
        value="<?php echo isset($_GET['user']) ? $_GET['user'] : '' ?>">

        <input type="password" name="password" placeholder="🔒 Password">

        <button type="submit">LOGIN</button>
    </form>

    <div class="footer">
        © Sistem Perpustakaan
    </div>

</div>

<script>
/* RIPPLE BUTTON */
document.querySelector('button').addEventListener('click', function(e){
    let x = e.offsetX;
    let y = e.offsetY;

    let ripple = document.createElement('span');
    ripple.classList.add('ripple');
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';

    this.appendChild(ripple);

    setTimeout(()=> ripple.remove(),500);
});
</script>

</body>
</html>