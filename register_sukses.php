<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon - Registrasi Sukses</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        
        .main-card { background: #ffffff; width: 1000px; max-width: 100%; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: flex; overflow: hidden; }
        .image-section { flex: 1; background-image: url('images/proses-salon.jpg'); background-size: cover; background-position: center; min-height: 520px; }
        .form-section { flex: 1.2; padding: 60px; display: flex; flex-direction: column; justify-content: center; align-items: flex-start; }
        
        .logo-brand { font-family: 'Times New Roman', serif; font-size: 28px; font-weight: bold; color: #333; margin-bottom: 8px; }
        .success-title { font-size: 15px; color: #555; margin-bottom: 30px; }
        
        .btn-login { display: block; text-align: center; text-decoration: none; width: 100%; max-width: 320px; padding: 14px; background-color: #ded7cd; color: #6e5840; border: none; border-radius: 12px; font-size: 15px; font-weight: bold; transition: background 0.2s; }
        .btn-login:hover { background-color: #d2cabf; }
    </style>
</head>
<body>

    <div class="main-card">
        <div class="image-section"></div>
        <div class="form-section">
            <div class="logo-brand"><i>S</i>alon</div>
            <div class="success-title">Berhasil membuat akun</div>
            
            <a href="login.php" class="btn-login">Login</a>
        </div>
    </div>

</body>
</html>