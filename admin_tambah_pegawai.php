<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Salon Admin - Tambah Pegawai</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fdfcfb; margin: 0; }
        
        .admin-container {
            max-width: 600px; /* Dipersempit biar form vertikalnya tidak terlalu molor ke samping */
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .page-title { font-size: 26px; font-weight: bold; color: #4a3525; margin-bottom: 30px; }

        /* Desain Kotak Input Polos Abu-Abu Ringan */
        .form-vertical-group {
            margin-bottom: 15px;
        }
        
        .form-vertical-group input {
            width: 100%;
            padding: 14px;
            background-color: #f5f5f5;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            color: #333;
            box-sizing: border-box;
            outline: none;
        }

        .form-vertical-group input::placeholder {
            color: #a0a0a0;
        }

        /* Tombol Aksi di Kanan Bawah Form */
        .btn-container {
            margin-top: 25px;
        }
        .btn-admin-add { 
            background-color: #bfa38a; 
            color: #ffffff; 
            border: none; 
            padding: 12px 35px; 
            font-size: 14px; 
            font-weight: bold; 
            border-radius: 4px; 
            cursor: pointer; 
            float: right; 
        }
        .btn-admin-add:hover { background-color: #a88e76; }
        
        .btn-back {
            color: #4a3525;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
            margin-top: 12px;
        }
        
        .clear-float { clear: both; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand-title" style="margin-bottom:0;">Salon</div>
        <div class="nav-links">
            <a href="admin_dashboard.php">Laporan</a>
            <a href="admin_pelanggan.php">Data Pelanggan</a>
            <a href="admin_pegawai.php" class="active">Data Pegawai</a>
        </div>
    </nav>

    <div class="admin-container">
        <div class="page-title">Tambah Pegawai</div>
        
        <form action="#" method="POST">
            <div class="form-vertical-group">
                <input type="text" placeholder="ID Pegawai" required>
            </div>
            <div class="form-vertical-group">
                <input type="text" placeholder="Nama" required>
            </div>
            <div class="form-vertical-group">
                <input type="text" placeholder="Divisi" required>
            </div>
            <div class="form-vertical-group">
                <input type="email" placeholder="Email" required>
            </div>
            <div class="form-vertical-group">
                <input type="text" placeholder="No Telepon" required>
            </div>
            <div class="form-vertical-group">
                <input type="text" placeholder="Alamat" required>
            </div>
            <div class="form-vertical-group">
                <input type="text" placeholder="Tanggal Lahir" required>
            </div>
            
            <div class="btn-container">
                <a href="admin_pegawai.php" class="btn-back">← Kembali</a>
                <button type="submit" class="btn-admin-add">TAMBAH</button>
                <div class="clear-float"></div>
            </div>
        </form>
    </div>

</body>
</html>