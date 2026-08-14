<?php 
// Mengaktifkan session PHP
session_start();

// Menghubungkan ke database
include 'koneksi.php';

// Menangkap data yang dikirim dari form login
$username = $_POST['username'];
$password = md5($_POST['password']); // Ubah ke MD5 karena di database kita simpan pakai MD5

// Menyeleksi data admin dengan username dan password yang sesuai
$data = mysqli_query($koneksi,"SELECT * FROM admin WHERE username='$username' AND password='$password'");

// Menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($data);

if($cek > 0){
    // Kalau benar, buat session login
    $_SESSION['username'] = $username;
    $_SESSION['status'] = "login";
    header("location:index.php"); // Arahkan ke halaman CRUD
}else{
    // Kalau salah, kembalikan ke halaman login dengan pesan gagal
    header("location:login.php?pesan=gagal");
}
?>