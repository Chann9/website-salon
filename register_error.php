<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon - Gagal Registrasi</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        
        .main-card { background: #ffffff; width: 1000px; max-width: 100%; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: flex; overflow: hidden; }
        .image-section { flex: 1; background-image: url('images/proses-salon.jpg'); background-size: cover; background-position: center; min-height: 520px; }
        .form-section { flex: 1.2; padding: 50px; display: flex; flex-direction: column; justify-content: center; align-items: flex-start; }
        
        .logo-brand { font-family: 'Times New Roman', serif; font-size: 28px; font-weight: bold; color: #333; margin-bottom: 5px; }
        .error-title { font-size: 15px; color: #333; margin-bottom: 25px; font-weight: 500; }
        
        .form-container { width: 100%; max-width: 400px; }
        .input-group { margin-bottom: 12px; }
        .input-group input { width: 100%; padding: 14px 20px; background-color: #b0916e; border: none; border-radius: 12px; font-size: 14px; color: #ffffff; outline: none; }
        
        .btn-submit { width: 100%; padding: 14px; background-color: #ded7cd; color: #6e5840; border: none; border-radius: 12px; font-size: 14px; font-weight: bold; cursor: pointer; margin-top: 15px; text-transform: uppercase; }
    </style>
</head>
<body>

    <div class="main-card">
        <div class="image-section"></div>
        <div class="form-section">
            <div class="logo-brand"><i>S</i>alon</div>
            <div class="error-title">Email tidak ditemukan</div>
            
            <form class="form-container" action="register.php" method="POST">
                <div class="input-group"><input type="text" placeholder="Nama Pertama"></div>
                <div class="input-group"><input type="text" placeholder="Nama Belakang"></div>
                <div class="input-group"><input type="email" placeholder="Alamat Email"></div>
                <div class="input-group"><input type="password" placeholder="Password"></div>
                <div class="input-group"><input type="text" placeholder="No. Telepon"></div>
                <button type="submit" class="btn-submit">Buat Akun</button>
            </form>
        </div>
    </div>

</body>
</html>