<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir - Validasi Transaksi</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fdfcfb; margin: 0; }
        .center-box-container { max-width: 850px; margin: 60px auto; padding: 0 20px; }
        
        .dark-brown-card { background-color: #4a3b2c; border-radius: 6px; padding: 60px 40px; text-align: center; color: #ffffff; }
        .card-question { font-size: 20px; font-weight: bold; margin-bottom: 40px; }
        
        /* Tombol Pilihan Menu */
        .btn-booking-choice { display: block; width: 60%; margin: 15px auto; padding: 14px; font-size: 15px; font-weight: bold; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; transition: background 0.2s; }
        .btn-belum { background-color: #c2b4a6; color: #333; }
        .btn-belum:hover { background-color: #b3a495; }
        .btn-sudah { background-color: #bfa38a; color: #ffffff; }
        .btn-sudah:hover { background-color: #aa8f77; }

        .nav-links a.active-kasir { color: #ff00cc !important; border-bottom: 2px solid #ff00cc; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand-title" style="margin-bottom:0;">Salon</div>
        <div class="nav-links">
            <a href="kasir_dashboard.php">Home</a>
            <a href="kasir_pilih_booking.php" class="active-kasir">Buat Transaksi</a>
            <a href="kasir_absen.php">Absen Pegawai</a>
            <a href="logout.php">Keluar</a>
        </div>
    </nav>

    <div class="center-box-container">
        <div class="dark-brown-card">
            <div class="card-question">Apakah pelanggan sudah booking?</div>
            
            <a href="kasir_transaksi_baru.php" class="btn-booking-choice btn-belum">Belum Booking</a>
            <a href="kasir_validasi_booking.php" class="btn-booking-choice btn-sudah">Sudah Booking</a>
        </div>
    </div>

</body>
</html>