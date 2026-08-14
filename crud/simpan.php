<?php 
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit;
}
?>
<?php 
include 'koneksi.php';

$nis = $_POST['nis'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$alamat = $_POST['alamat'];

mysqli_query($koneksi, "INSERT INTO siswa VALUES('', '$nis', '$nama', '$kelas', '$alamat')");
header("location:index.php");
?>