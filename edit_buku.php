<?php
include 'connect.php';
$id = $_GET['id'];

$data = mysqli_query($koneksi,"SELECT * FROM TB_buku WHERE Id_Buku='$id'");
$d = mysqli_fetch_assoc($data);
?>

<form method="post" action="update_buku.php">
<input type="hidden" name="id" value="<?= $d['Id_Buku']; ?>">

<input type="text" name="judul" value="<?= $d['Judul_Buku']; ?>"><br>
<input type="text" name="pengarang" value="<?= $d['Pengarang']; ?>"><br>
<input type="text" name="tahun" value="<?= $d['Tahun']; ?>"><br>

<button type="submit">Update</button>
</form>