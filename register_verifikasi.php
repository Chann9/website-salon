<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon - Verifikasi Email</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        
        .main-card { background: #ffffff; width: 1000px; max-width: 100%; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: flex; overflow: hidden; }
        .image-section { flex: 1; background-image: url('images/proses-salon.jpg'); background-size: cover; background-position: center; min-height: 520px; }
        .form-section { flex: 1.2; padding: 60px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; }
        
        .logo-brand { font-family: 'Times New Roman', serif; font-size: 28px; font-weight: bold; color: #333; margin-bottom: 5px; }
        .form-section h2 { font-size: 16px; color: #444; margin-bottom: 30px; font-weight: normal; }
        
        .form-container { width: 100%; max-width: 380px; }
        .input-group { margin-bottom: 20px; }
        .input-group input { width: 100%; padding: 16px; background-color: #b0916e; border: none; border-radius: 14px; font-size: 15px; color: #ffffff; text-align: center; font-weight: bold; letter-spacing: 2px; outline: none; }
        
        /* Tombol Verifikasi Solid Hitam Sesuai Mockup */
        .btn-verify { width: 100%; padding: 16px; background-color: #000000; color: #ffffff; border: none; border-radius: 14px; font-size: 15px; font-weight: bold; cursor: pointer; text-transform: uppercase; }
    </style>
</head>
<body>

    <div class="main-card">
        <div class="image-section"></div>
        <div class="form-section">
            <div class="logo-brand"><i>S</i>alon</div>
            <h2>Verifikasi Email</h2>
            
            <form class="form-container" action="register_sukses.php" method="POST">
                <div class="input-group">
                    <input type="text" placeholder="Kode Verifikasi" required>
                </div>
                <button type="submit" class="btn-verify">Verifikasi</button>
            </form>
        </div>
    </div>

</body>
</html>