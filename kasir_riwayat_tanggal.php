<?php
session_start();
include 'koneksi.php';

// 1. Ambil tanggal yang dipilih dari input kalender (jika belum memilih, default ke hari ini)
$tanggal_pilihan = isset($_GET['tanggal']) ? mysqli_real_escape_string($koneksi, $_GET['tanggal']) : date('Y-m-d');

// Format tanggal untuk tampilan judul besar (contoh: 25-06-2026)
$format_judul_tgl = date('d-m-Y', strtotime($tanggal_pilihan));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir - Riwayat Transaksi</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fdfcfb; margin: 0; }
        .kasir-container {
    max-width: 1100px;
    margin: 70px auto 40px auto;
    padding: 0 20px;
}
        .main-title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 5px; }
        
        /* Sub Navigasi Atas */
        .sub-nav {
    display: flex;
    gap: 50px;
    margin-top: 40px;
    margin-bottom: 30px;
    border-bottom: 1px solid #e0e0e0;
    padding-bottom: 12px;
}
        .sub-nav a { text-decoration: none; color: #666; font-size: 14px; font-weight: 500; }
        .sub-nav a.active-sub { color: #ff00cc; font-weight: bold; }

        /* Box Utama Cokelat */
        .kasir-box { background-color: #a38463; border-radius: 4px; padding: 20px; color: #ffffff; }
        .box-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .box-title { font-size: 18px; font-weight: bold; margin: 0; }
        
        /* Input Tanggal / Kalender Kanan Atas Box */
        .date-picker-inline { 
            padding: 8px 15px; 
            border-radius: 20px; 
            border: none; 
            outline: none; 
            background-color: #ffffff; 
            color: #333;
            font-family: Arial, sans-serif;
            cursor: pointer;
        }
        
        /* Tabel Data */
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
        
        
        <div class="sub-nav">
            <a href="kasir_dashboard.php">Transaksi Hari Ini</a>
            <a href="kasir_riwayat_tanggal.php" class="active-sub">Riwayat Transaksi</a>
            <a href="kasir_edit_transaksi.php">Cari Transaksi</a>
        </div>

        <div class="kasir-box">
            <div class="box-header">
                <h3 class="box-title">Riwayat Transaksi</h3>
                
                <form action="" method="GET" id="form-tanggal">
                    <input type="date" name="tanggal" class="date-picker-inline" value="<?php echo $tanggal_pilihan; ?>" onchange="document.getElementById('form-tanggal').submit();">
                </form>
            </div>
            
            <table class="table-kasir">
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
                    // Query data transaksi berdasarkan filter tanggal kalender yang diklik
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
                                     WHERE DATE(t.tanggal_transaksi) = '$tanggal_pilihan'
                                     ORDER BY t.tanggal_transaksi DESC";
                    
                    $query_riwayat = mysqli_query($koneksi, $query_string);

                    if (!$query_riwayat) {
                        echo "<tr><td colspan='6' style='text-align:center; color:red;'>Error: " . mysqli_error($koneksi) . "</td></tr>";
                    } elseif (mysqli_num_rows($query_riwayat) == 0) {
                        echo "<tr><td colspan='6' style='text-align:center; color:#999; padding: 30px;'>Tidak ada riwayat transaksi pada tanggal ini.</td></tr>";
                    } else {
                        while ($row = mysqli_fetch_assoc($query_riwayat)) {
                            $nama_pelanggan = !empty(trim($row['nama_pelanggan'])) ? $row['nama_pelanggan'] : "Pelanggan Umum";
                            $format_jam = date('d-m-Y H:i', strtotime($row['tanggal_transaksi']));
                            
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['id_transaksi']) . "</td>";
                            echo "<td>" . htmlspecialchars($nama_pelanggan) . "</td>";
                            echo "<td>" . $format_jam . "</td>";
                            echo "<td>" . htmlspecialchars($row['metode_pembayaran']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nama_pegawai']) . "</td>";
                            echo "<td>Rp " . number_format($row['total_bayar'], 0, ',', '.') . "</td>";
                            echo "</tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>