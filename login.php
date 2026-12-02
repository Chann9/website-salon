<?php
session_start();
include 'koneksi.php';

$error_message = ""; // Variabel baru untuk menampung pesan kesalahan

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $password = mysqli_real_escape_string($koneksi, trim($_POST['password']));

    // Mencari data di tabel pelanggan murni dari database
    $query = "SELECT * FROM pelanggan WHERE email='$email'";
    $result = mysqli_query($koneksi, $query);
    if(mysqli_num_rows($result) > 0){
        $data = mysqli_fetch_assoc($result);
        if ($password == $data['password']) {
            $_SESSION['pelanggan'] = $data;
            $_SESSION['id_pelanggan'] = $data['id'];
            header("Location: home.php");
            exit();
        }else{
            $error_message = "Email atau Password salah.";
        }
    }else{
    $error_message = "Email atau Password salah.";
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Salon - Masuk</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .container { background: #fff; width: 900px; display: flex; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .left-side { width: 50%; background: url('https://images.unsplash.com/photo-1562322140-8baeececf3df?q=80&w=600') center/cover; }
        .right-side { width: 50%; padding: 60px 40px; display: flex; flex-direction: column; justify-content: center; align-items: center; }
        h1 { font-family: 'Times New Roman', serif; color: #8c6239; font-size: 32px; margin-bottom: 5px; }
        .subtitle { font-size: 13px; color: #666; text-align: center; margin-bottom: 30px; line-height: 1.4; }
        .input-group { width: 100%; margin-bottom: 15px; }
        .input-group input { width: 100%; padding: 16px 20px; background-color: #c4a482; border: none; border-radius: 12px; color: #fff; font-size: 14px; outline: none; }
        .input-group input::placeholder { color: rgba(255,255,255,0.8); }
        .btn-submit { width: 100%; padding: 16px; background-color: #eaddca; color: #5c3a21; border: none; border-radius: 12px; font-weight: bold; cursor: pointer; font-size: 15px; margin-top: 10px; }
        .links { margin-top: 20px; font-size: 13px; color: #666; text-align: center; }
        .links a { color: #8c6239; text-decoration: none; font-weight: bold; }
        
        /* Tambahan style text untuk notifikasi error agar terlihat rapi */
        .error-notif { width: 100%; max-width: 320px; color: #d32f2f; font-size: 13px; text-align: center; margin-bottom: 15px; font-weight: 500; }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-side"></div>
        <div class="right-side">
            <h1>Salon</h1>
            <div class="subtitle">Masuk untuk melanjutkan<br>Masuk menggunakan akun anda</div>
            
            <?php if (!empty($error_message)): ?>
                <div class="error-notif">
                    ⚠️ <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" style="width: 100%; max-width: 320px;">
                <div class="input-group">
                    <input type="email" name="email" placeholder="Username / Email" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn-submit">Masuk</button>
                <div class="links">
                    <p style="margin-bottom: 10px;"><a href="login_pegawai.php">Masuk sebagai pegawai</a></p>
                    <p>Belum punya akun? <a href="register.php">Buat akun</a></p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>