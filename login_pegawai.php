<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username_pegawai']));
    $password = mysqli_real_escape_string($koneksi, trim($_POST['password_pegawai']));

    $query  = "SELECT * FROM pegawai WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        // Simpan data pegawai ke session untuk divalidasi di tahap 2
        $_SESSION['temp_pegawai'] = mysqli_fetch_assoc($result);
        header("Location: verifikasi_id.php");
        exit();
    } else {
        echo "<script>alert('Username atau Password Pegawai Salah!'); window.location.href='login_pegawai.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Salon - Login Pegawai</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .main-card { background: #ffffff; width: 1000px; max-width: 100%; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 80px 40px; display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative; }
        .logo-left { position: absolute; top: 40px; left: 40px; font-family: 'Times New Roman', serif; font-size: 26px; font-weight: bold; color: #333; text-decoration: none; }
        h1 { font-size: 26px; font-weight: 500; color: #111; margin-bottom: 8px; }
        p { font-size: 13px; color: #777; margin-bottom: 35px; }
        .form-container { width: 100%; max-width: 380px; text-align: center; }
        .input-group { margin-bottom: 16px; }
        .input-group input { width: 100%; padding: 16px 24px; background-color: #b0916e; border: none; border-radius: 14px; font-size: 15px; color: #ffffff; outline: none; }
        .input-group input::placeholder { color: rgba(255,255,255,0.85); }
        .btn-black { width: 100%; padding: 16px; background-color: #000000; color: #ffffff; border: none; border-radius: 14px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="main-card">
        <a href="login.php" class="logo-left"><i>S</i>alon</a>
        <h1>Masuk untuk melanjutkan</h1>
        <p>Masuk menggunakan akun anda</p>
        <form class="form-container" action="" method="POST">
            <div class="input-group">
                <input type="text" name="username_pegawai" placeholder="Username" required>
            </div>
            <div class="input-group">
                <input type="password" name="password_pegawai" placeholder="Password" required>
            </div>
            <button type="submit" class="btn-black">Masuk</button>
        </form>
    </div>
</body>
</html>