<!DOCTYPE html>
<html>
<head>
    <title>Login - CRUD Data Siswa</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        .login-box { width: 300px; margin: 100px auto; padding: 20px; border: 1px solid #ccc; background: #f9f9f9; }
        .login-box input { width: 90%; padding: 8px; margin-bottom: 10px; }
        .pesan { text-align: center; color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login Admin</h2>
        
        <?php 
        if(isset($_GET['pesan'])){
            if($_GET['pesan'] == "gagal"){
                echo "<div class='pesan'>Login gagal! Username atau password salah.</div>";
            } else if($_GET['pesan'] == "logout"){
                echo "<div class='pesan' style='color:green;'>Anda telah berhasil logout.</div>";
            } else if($_GET['pesan'] == "belum_login"){
                echo "<div class='pesan'>Anda harus login untuk mengakses halaman admin.</div>";
            }
        }
        ?>

        <form method="post" action="proses_login.php">
            <label>Username</label>
            <input type="text" name="username" required>
            
            <label>Password</label>
            <input type="password" name="password" required>
            
            <input type="submit" value="LOGIN" class="btn">
        </form>
    </div>
</body>
</html>