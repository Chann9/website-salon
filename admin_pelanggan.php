<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Salon Admin - Data Pelanggan</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fdfcfb; margin: 0; }
        
        .admin-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .page-title { font-size: 26px; font-weight: bold; color: #4a3525; margin-bottom: 30px; }
        
        /* Desain Tabel Data Pelanggan */
        .admin-table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .admin-table th { background-color: #bfa38a; color: #ffffff; font-weight: normal; padding: 12px; text-align: left; font-size: 14px; border: 1px solid #dcd1c4; }
        .admin-table td { padding: 12px; font-size: 14px; color: #333; border: 1px solid #e2e2e2; background-color: #ffffff; }
        
        /* Tombol Simpan Perubahan Kanan Bawah */
        .btn-save-changes { background-color: #bfa38a; color: #ffffff; border: none; padding: 10px 25px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; float: right; }
        .btn-save-changes:hover { background-color: #a88e76; }
        .clear-float { clear: both; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand-title" style="margin-bottom:0;">Salon</div>
        <div class="nav-links">
            <a href="admin_dashboard.php">Laporan</a>
            <a href="admin_pelanggan.php" class="active">Data Pelanggan</a>
            <a href="admin_pegawai.php">Data Pegawai</a>
        </div>
    </nav>

    <div class="admin-container">
        <div class="page-title">Data Pelanggan</div>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>No Telepon</th>
                    <th>Alamat</th>
                    <th>Jumlah Transaksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Nama</td>
                    <td>Nama</td>
                    <td>XXXXXX</td>
                    <td>XXXXXX</td>
                    <td>jl. XXXXXX</td>
                    <td>XXX</td>
                </tr>
                <tr>
                    <td>Nama</td>
                    <td>Nama</td>
                    <td>XXXXXX</td>
                    <td>XXXXXX</td>
                    <td>jl. xxxxxx</td>
                    <td>XX</td>
                </tr>
                <tr>
                    <td>Nama</td>
                    <td>Nama</td>
                    <td>XXXXXX</td>
                    <td>XXXXXX</td>
                    <td>jl. xxxxxx</td>
                    <td>X</td>
                </tr>
            </tbody>
        </table>
        
        <button class="btn-save-changes">Simpan perubahan</button>
        <div class="clear-float"></div>
    </div>

</body>
</html>