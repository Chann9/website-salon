<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Salon Admin - Data Pegawai</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fdfcfb; margin: 0; }
        
        .admin-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .page-header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .page-title { font-size: 26px; font-weight: bold; color: #4a3525; margin: 0; }
        
        /* Tombol Navigasi ke Halaman Tambah */
        .btn-to-add {
            background-color: #bfa38a;
            color: #ffffff;
            text-decoration: none;
            padding: 12px 25px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 4px;
            transition: background 0.2s;
        }
        .btn-to-add:hover { background-color: #a88e76; }

        /* Desain Tabel Admin */
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .admin-table th { background-color: #bfa38a; color: #ffffff; font-weight: normal; padding: 12px; text-align: left; font-size: 14px; border: 1px solid #dcd1c4; }
        .admin-table td { padding: 12px; font-size: 14px; color: #333; border: 1px solid #e2e2e2; background-color: #ffffff; }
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
        
        <div class="page-header-flex">
            <div class="page-title">Data Pegawai</div>
            <a href="admin_tambah_pegawai.php" class="btn-to-add">+ Tambah Pegawai</a>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID Pegawai</th>
                    <th>Nama</th>
                    <th>Divisi</th>
                    <th>Email</th>
                    <th>No Telepon</th>
                    <th>Alamat</th>
                    <th>Tanggal Lahir</th>
                    <th>Kehadiran</th>
                    <th>Bolos</th>
                    <th>Cuti</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>XXXXXX</td>
                    <td>Nama</td>
                    <td>XXXXXX</td>
                    <td>XXXXXX</td>
                    <td>XXXXXX</td>
                    <td>jl. xxxxxx</td>
                    <td>XX-XX-XXXX</td>
                    <td>XX</td>
                    <td>XX</td>
                    <td>XX</td>
                </tr>
                <tr>
                    <td>XXXXXX</td>
                    <td>Nama</td>
                    <td>XXXXXX</td>
                    <td>XXXXXX</td>
                    <td>XXXXXX</td>
                    <td>jl. xxxxxx</td>
                    <td>XX-XX-XXXX</td>
                    <td>XX</td>
                    <td>XX</td>
                    <td>XX</td>
                </tr>
            </tbody>
        </table>
        
    </div>

</body>
</html>