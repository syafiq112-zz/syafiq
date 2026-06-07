<?php
session_start();
include 'connect.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi,"SELECT * FROM TB_Admin 
WHERE Username='$username' 
AND Password='$password'");

$cek = mysqli_num_rows($query);

if($cek > 0){
    $_SESSION['username'] = $username;
    header("location:admin.php");
}else{
    echo "Login gagal";
}
?>