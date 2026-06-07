<?php session_start(); ?>

<form method="post" action="proses_peminjaman.php">
<input type="text" name="id_peminjaman" placeholder="ID Peminjaman"><br>
<input type="text" name="id_anggota" placeholder="ID Anggota"><br>
<input type="text" name="id_buku" placeholder="ID Buku"><br>
<input type="date" name="tgl_pinjam"><br>
<input type="date" name="tgl_kembali"><br>

<button type="submit">Simpan</button>
</form>