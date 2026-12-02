<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon - Login Gagal</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        
        .header-nav { position: absolute; top: 0; left: 0; width: 100%; display: flex; justify-content: space-between; align-items: center; padding: 20px 40px; }
        .logo-brand { font-family: 'Times New Roman', serif; font-size: 24px; font-weight: bold; color: #333; text-decoration: none; }
        
        .main-card { background: #ffffff; width: 1000px; max-width: 100%; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: flex; overflow: hidden; margin-top: 60px; }
        .form-section { flex: 1.2; padding: 60px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; }
        .image-section { flex: 1; background-image: url('images/model-salon.jpg'); background-size: cover; background-position: center; min-height: 480px; }
        
        .form-section h1 { font-size: 28px; font-weight: 600; color: #111; margin-bottom: 8px; }
        .error-alert { font-size: 14px; color: #333; margin-bottom: 35px; font-weight: 500; }
        
        .form-container { width: 100%; max-width: 380px; }
        .input-group { margin-bottom: 16px; }
        .input-group input { width: 100%; padding: 16px 24px; background-color: #b0916e; border: none; border-radius: 14px; font-size: 15px; color: #ffffff; outline: none; }
        
        /* Tombol Hitam Sesuai Kondisi Gagal Login di Mockup */
        .btn-black { width: 100%; padding: 16px; background-color: #000000; color: #ffffff; border: none; border-radius: 14px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        
        .bottom-text { margin-top: 30px; font-size: 14px; color: #444; }
        .bottom-text a { color: #000; font-weight: bold; text-decoration: none; }
    </style>
</head>
<body>

    <div class="header-nav">
        <a href="login.php" class="logo-brand"><i>S</i>alon</a>
    </div>

    <div class="main-card">
        <div class="form-section">
            <h1>Masuk untuk melanjutkan</h1>
            <div class="error-alert">Email atau Name salah, silahkan input ulang</div>
            
            <form class="form-container" action="login.php" method="POST">
                <div class="input-group">
                    <input type="text" placeholder="Username" required>
                </div>
                <div class="input-group">
                    <input type="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn-black">Masuk</button>
            </form>
            
            <div class="bottom-text">
                Belum punya akun? <a href="register.php">Buat akun</a>
            </div>
        </div>
        <div class="image-section"></div>
    </div>

</body>
</html>