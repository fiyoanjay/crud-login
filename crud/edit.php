<?php 
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit;
}
?>
<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <h2>Edit Data Siswa</h2>
    <a href="index.php">Kembali</a>
    <br><br>
    <?php
    $id = $_GET['id'];
    $data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
    while($d = mysqli_fetch_array($data)){
    ?>
    <form method="post" action="update.php">
        <table>
            <tr>
                <td>NIS</td>
                <td>
                    <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                    <input type="text" name="nis" value="<?php echo $d['nis']; ?>" required>
                </td>
            </tr>
            <tr><td>Nama</td><td><input type="text" name="nama" value="<?php echo $d['nama']; ?>" required></td></tr>
            <tr><td>Kelas</td><td><input type="text" name="kelas" value="<?php echo $d['kelas']; ?>" required></td></tr>
            <tr><td>Alamat</td><td><textarea name="alamat" required><?php echo $d['alamat']; ?></textarea></td></tr>
            <tr><td></td><td><input type="submit" value="UPDATE"></td></tr>
        </table>
    </form>
    <?php } ?>
</body>
</html>