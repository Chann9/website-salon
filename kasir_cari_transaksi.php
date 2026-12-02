<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir - Cari Transaksi</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fdfcfb; margin: 0; }
        .kasir-container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        .main-title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 5px; }
        
        .sub-nav { display: flex; gap: 30px; margin-bottom: 25px; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; }
        .sub-nav a { text-decoration: none; color: #666; font-size: 14px; font-weight: 500; }
        .sub-nav a.active-sub { color: #ff00cc; font-weight: bold; }

        .kasir-box { background-color: #a38463; border-radius: 4px; padding: 20px; color: #ffffff; }
        .box-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .box-title { font-size: 18px; font-weight: bold; margin: 0; }
        
        .search-bar-inline { padding: 8px 15px; border-radius: 20px; border: none; width: 250px; outline: none; }
        
        .table-kasir { width: 100%; border-collapse: separate; border-spacing: 0; background-color: #ffffff; border-radius: 4px; overflow: hidden; }
        .table-kasir th { background-color: #d1c2b0; color: #333; padding: 12px; font-size: 13px; text-align: center; }
        .table-kasir td { padding: 12px; color: #333; font-size: 13px; text-align: center; border-bottom: 1px solid #f0f0f0; }
        
        .nav-links a.active-kasir { color: #ff00cc !important; border-bottom: 2px solid #ff00cc; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand-title" style="margin-bottom:0;">Salon</div>
        <div class="nav-links">
            <a href="kasir_dashboard.php" class="active-kasir">Home</a>
            <a href="kasir_pilih_booking.php">Buat Transaksi</a>
            <a href="kasir_absen.php">Absen Pegawai</a>
            <a href="logout.php">Keluar</a>
        </div>
    </nav>

    <div class="kasir-container">
        <div class="main-title">Transaksi xx-xx-xxxx</div>
        
        <div class="sub-nav">
            <a href="kasir_dashboard.php">Transaksi Hari Ini</a>
            <a href="kasir_riwayat_tanggal.php">Riwayat Transaksi</a>
            <a href="kasir_cari_transaksi.php" class="active-sub">Cari Transaksi</a>
        </div>

        <div class="kasir-box">
            <div class="box-header">
                <h3 class="box-title">Cari Transaksi</h3>
                <input type="text" class="search-bar-inline" placeholder="🔍 ID Transaksi atau nama">
            </div>
            
            <table class="table-kasir">
                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Treatment</th>
                        <th>Penanggung Jawab</th>
                        <th>Total Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>xxxxxx</td>
                        <td>Nama</td>
                        <td>xx-xx-xxxx</td>
                        <td>xxxxxx, xxxxxx, xxxxxx</td>
                        <td>xxxxxx, xxxxxx</td>
                        <td>Rp xxx.xxx</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>