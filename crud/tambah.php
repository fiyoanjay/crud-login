<?php 
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Siswa</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <h2>Tambah Data Siswa</h2>
    <a href="index.php">Kembali</a>
    <br><br>
    <form method="post" action="simpan.php">
        <table>
            <tr><td>NIS</td><td><input type="text" name="nis" required></td></tr>
            <tr><td>Nama</td><td><input type="text" name="nama" required></td></tr>
            <tr><td>Kelas</td><td><input type="text" name="kelas" required></td></tr>
            <tr><td>Alamat</td><td><textarea name="alamat" required></textarea></td></tr>
            <tr><td></td><td><input type="submit" value="SIMPAN"></td></tr>
        </table>
    </form>
</body>
</html>