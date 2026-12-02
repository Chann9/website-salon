<?php
session_start();
include 'koneksi.php';

// Ambil tanggal hari ini dengan format database (YYYY-MM-DD)
$hari_ini = date('Y-m-d');

// Hitung total nominal transaksi khusus hari ini untuk bagian baris bawah tabel
$query_total_hari_ini = mysqli_query($koneksi, "SELECT SUM(total_bayar) AS total_rp FROM transaksi WHERE DATE(tanggal_transaksi) = '$hari_ini'");
$data_total = mysqli_fetch_assoc($query_total_hari_ini);
$total_pendapatan_hari_ini = !empty($data_total['total_rp']) ? $data_total['total_rp'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Salon - Dashboard Kasir</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fdfcfb; }
        
        /* Navbar Style */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 25px 60px; background-color: #fff; box-shadow: 0 2px 15px rgba(0,0,0,0.02); }
        .brand-title { font-family: 'Times New Roman', serif; font-size: 32px; font-weight: bold; color: #8c6239; text-decoration: none; }
        .nav-links { display: flex; gap: 35px; list-style: none; align-items: center; }
        .nav-links a { text-decoration: none; font-size: 16px; color: #555; font-weight: 500; }
        .nav-links a.active { color: #e01bb2; font-weight: bold; text-decoration: underline; }
        
        /* Sub-Menu Transaksi Tabs */
        .submenu-container { max-width: 1200px; margin: 30px auto 0 auto; padding: 0 60px; }
        .tabs-menu { display: flex; gap: 30px; margin-bottom: 20px; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; }
        .tabs-menu a { text-decoration: none; font-size: 15px; font-weight: bold; color: #aaa; }
        .tabs-menu a.tab-active { color: #e01bb2; }
        
        /* Main Table Layout Sesuai Mockup */
        .table-section-title { font-size: 20px; font-weight: bold; margin-bottom: 25px; color: #000; display: flex; justify-content: space-between; align-items: center; }
        .btn-edit-transaksi { background-color: #bfa38a; color: #fff; padding: 8px 18px; border-radius: 20px; text-decoration: none; font-size: 14px; font-weight: 500; }
        .btn-edit-transaksi:hover { background-color: #a88e76; }
        
        .main-table-kasir { width: 100%; border-collapse: collapse; background-color: #fff; border-radius: 4px; overflow: hidden; }
        .main-table-kasir th { background-color: #c2b09e; color: #fff; font-weight: 600; padding: 15px; text-align: center; font-size: 14px; }
        .main-table-kasir td { padding: 15px; font-size: 14px; color: #333; border-bottom: 1px solid #f0e6df; text-align: center; }
        
        /* Baris Total di Bawah */
        .row-total-footer { background-color: #c2b09e; color: #fff; font-weight: bold; }
        .row-total-footer td { color: #fff; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="kasir_dashboard.php" class="brand-title">Salon</a>
    <div class="nav-links">
        <a href="kasir_dashboard.php" class="active">Home</a>
        <a href="kasir_pilih_booking.php">Buat Transaksi</a>
        <a href="absen_pegawai.php">Absen Pegawai</a>
        <a href="logout.php" style="color: #555;">Keluar</a>
    </div>
</nav>

<div class="submenu-container">
    <div class="tabs-menu">
        <a href="kasir_dashboard.php" class="tab-active">Transaksi Hari Ini</a>
        <a href="kasir_riwayat_tanggal.php">Riwayat Transaksi</a>
        <a href="kasir_edit_transaksi.php">Cari Transaksi</a>
    </div>

    <div class="table-section-title">
        <span>Transaksi Hari Ini</span>
    </div>

    <table class="main-table-kasir">
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal</th>
                <th>Metode Bayar</th>
                <th>Penanggung Jawab</th>
                <th>Total Transaksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query_string = "SELECT 
                                t.id_transaksi, 
                                CONCAT(p.nama_pertama, ' ', p.nama_belakang) AS nama_pelanggan, 
                                t.tanggal_transaksi, 
                                t.metode_pembayaran, 
                                pg.nama_pegawai, 
                                t.total_bayar 
                             FROM transaksi t
                             LEFT JOIN pelanggan p ON t.id_pelanggan = p.id
                             LEFT JOIN pegawai pg ON t.id_pegawai = pg.id_pegawai
                             WHERE DATE(t.tanggal_transaksi) = '$hari_ini'
                             ORDER BY t.tanggal_transaksi DESC";
            
            $query_transaksi = mysqli_query($koneksi, $query_string);

            if (!$query_transaksi) {
                echo "<tr><td colspan='6' style='text-align:center; color:red; padding:40px;'>Error Query: " . mysqli_error($koneksi) . "</td></tr>";
            } elseif (mysqli_num_rows($query_transaksi) == 0) {
                echo "<tr><td colspan='6' style='text-align:center; color:#999; padding:40px;'>Belum ada transaksi masuk untuk hari ini.</td></tr>";
            } else {
                while ($row = mysqli_fetch_assoc($query_transaksi)) {
                    $nama_pelanggan = !empty(trim($row['nama_pelanggan'])) ? $row['nama_pelanggan'] : "Pelanggan Umum";
                    $format_tgl = date('d-m-Y H:i', strtotime($row['tanggal_transaksi']));
                    
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id_transaksi']) . "</td>";
                    echo "<td>" . htmlspecialchars($nama_pelanggan) . "</td>";
                    echo "<td>" . $format_tgl . "</td>";
                    echo "<td>" . htmlspecialchars($row['metode_pembayaran']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_pegawai']) . "</td>";
                    echo "<td>Rp " . number_format($row['total_bayar'], 0, ',', '.') . "</td>";
                    echo "</tr>";
                }
            }
            ?>
            <tr class="row-total-footer">
                <td colspan="5" style="text-align: right; padding-right: 20px;">Total Transaksi Hari ini</td>
                <td>Rp <?php echo number_format($total_pendapatan_hari_ini, 0, ',', '.'); ?></td>
            </tr>
        </tbody>
    </table>
</div>

</body>
</html>