<?php
session_start();
include 'koneksi.php';

// 1. LOGIKA PROSES UPDATE MASSAL JIKA TOMBOL SIMPAN DIKLIK
if (isset($_POST['simpan_semua_perubahan'])) {
    if (!empty($_POST['trx'])) {
        foreach ($_POST['trx'] as $id_trx => $data) {
            $id_trx       = mysqli_real_escape_string($koneksi, $id_trx);
            $tanggal_baru = mysqli_real_escape_string($koneksi, $data['tanggal']);
            $metode_baru  = mysqli_real_escape_string($koneksi, $data['metode']);
            $kasir_baru   = mysqli_real_escape_string($koneksi, $data['kasir']);
            $total_baru   = mysqli_real_escape_string($koneksi, $data['total']);

            // Jalankan query update per baris data
            mysqli_query($koneksi, "UPDATE transaksi SET 
                tanggal_transaksi = '$tanggal_baru',
                metode_pembayaran = '$metode_baru',
                id_pegawai = '$kasir_baru',
                total_bayar = '$total_baru'
                WHERE id_transaksi = '$id_trx'");
        }
        echo "<script>alert('Semua perubahan transaksi berhasil disimpan!'); window.location='kasir_dashboard.php';</script>";
        exit;
    }
}

// 2. Ambil data kasir salon untuk opsi pilihan dropdown penanggung jawab
$list_kasir = [];
$res_k = mysqli_query($koneksi, "SELECT id_pegawai, nama_pegawai FROM pegawai WHERE divisi = 'kasir'");
while($k = mysqli_fetch_assoc($res_k)) { 
    $list_kasir[] = $k; 
}

// 3. LOGIKA PENCARIAN DATA TRANSAKSI
$keyword = "";
$kondisi_pencarian = "";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $keyword = mysqli_real_escape_string($koneksi, trim($_GET['search']));
    // Cari berdasarkan ID Transaksi ATAU Nama Depan/Belakang Pelanggan
    $kondisi_pencarian = "WHERE t.id_transaksi LIKE '%$keyword%' 
                          OR p.nama_pertama LIKE '%$keyword%' 
                          OR p.nama_belakang LIKE '%$keyword%'";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir - Edit Transaksi Keseluruhan</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fdfcfb; margin: 0; }
        .kasir-container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        .main-title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 5px; }
        
        .sub-nav { display: flex; gap: 30px; margin-bottom: 25px; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; }
        .sub-nav a { text-decoration: none; color: #666; font-size: 14px; font-weight: 500; }
        .sub-nav a.active-sub { color: #ff00cc; font-weight: bold; }

        /* Style Baru: Area Input Pencarian di Atas Tabel */
        .search-wrapper { margin-bottom: 20px; display: flex; justify-content: flex-end; }
        .search-form { display: flex; gap: 10px; width: 100%; max-width: 400px; }
        .input-search { flex-grow: 1; padding: 10px 15px; border: 1px solid #ccc; border-radius: 20px; font-size: 13px; outline: none; }
        .btn-search { background-color: #bfa38a; color: white; border: none; padding: 0 20px; border-radius: 20px; cursor: pointer; font-size: 13px; font-weight: bold; }
        .btn-search:hover { background-color: #a88e76; }
        .btn-clear { background-color: #666; color: white; text-decoration: none; padding: 10px 15px; border-radius: 20px; font-size: 13px; font-weight: bold; display: inline-block; }

        .kasir-box { background-color: #a38463; border-radius: 4px; padding: 20px; color: #ffffff; }
        .box-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .box-title { font-size: 18px; font-weight: bold; margin: 0; }
        
        .table-kasir { width: 100%; border-collapse: separate; border-spacing: 0; background-color: #ffffff; border-radius: 4px; overflow: hidden; }
        .table-kasir th { background-color: #d1c2b0; color: #333; padding: 12px; font-size: 13px; text-align: center; }
        .table-kasir td { padding: 12px; color: #333; font-size: 13px; text-align: center; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        
        .table-input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; text-align: center; font-size: 13px; }
        .table-select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-size: 13px; background-color: white; }

        .btn-save { background-color: #000000; color: #ffffff; border: none; padding: 12px 30px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; float: right; margin-top: 20px; margin-bottom: 30px; }
        .btn-save:hover { background-color: #222222; }
        .clear-float { clear: both; }
        
        .nav-links a.active-kasir { color: #ff00cc !important; border-bottom: 2px solid #ff00cc; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand-title" style="margin-bottom:0;">Salon</div>
        <div class="nav-links">
            <a href="kasir_dashboard.php" class="active-kasir">Home</a>
            <a href="kasir_transaksi_baru.php">Buat Transaksi</a>
            <a href="absen_pegawai.php">Absen Pegawai</a>
            <a href="logout.php">Keluar</a>
        </div>
    </nav>

    <div class="kasir-container">
        <div class="main-title">Master Edit Transaksi Salon</div>
        
        <div class="sub-nav">
            <a href="kasir_dashboard.php">Transaksi Hari Ini</a>
            <a href="kasir_riwayat_tanggal.php">Riwayat Transaksi</a>
            <a href="kasir_edit_transaksi.php" class="active-sub">Cari & Edit Transaksi</a>
        </div>

        <div class="search-wrapper">
            <form action="" method="GET" class="search-form">
                <input type="text" name="search" class="input-search" placeholder="Cari ID Transaksi / Nama Pelanggan..." value="<?php echo htmlspecialchars($keyword); ?>">
                <button type="submit" class="btn-search">Cari</button>
                <?php if(!empty($keyword)): ?>
                    <a href="kasir_edit_transaksi.php" class="btn-clear">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="kasir-box">
            <div class="box-header">
                <h3 class="box-title">
                    <?php echo !empty($keyword) ? "Hasil Pencarian: '".htmlspecialchars($keyword)."'" : "Semua Riwayat Transaksi"; ?>
                </h3>
            </div>
            
            <form action="" method="POST">
                <table class="table-kasir">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal & Waktu</th>
                            <th>Metode Bayar</th>
                            <th>Penanggung Jawab</th>
                            <th>Total Transaksi (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Kondisi string SQL disisipkan variabel $kondisi_pencarian hasil input text di atas
                        $query_string = "SELECT 
                                            t.id_transaksi, 
                                            CONCAT(p.nama_pertama, ' ', p.nama_belakang) AS nama_pelanggan, 
                                            t.tanggal_transaksi, 
                                            t.metode_pembayaran, 
                                            t.id_pegawai,
                                            pg.nama_pegawai, 
                                            t.total_bayar 
                                         FROM transaksi t
                                         LEFT JOIN pelanggan p ON t.id_pelanggan = p.id
                                         LEFT JOIN pegawai pg ON t.id_pegawai = pg.id_pegawai
                                         $kondisi_pencarian
                                         ORDER BY t.tanggal_transaksi DESC";
                        
                        $query_transaksi = mysqli_query($koneksi, $query_string);

                        if (mysqli_num_rows($query_transaksi) == 0) {
                            echo "<tr><td colspan='6' style='text-align:center; padding:30px;'>Transaksi tidak ditemukan. Coba kata kunci lain.</td></tr>";
                        } else {
                            while ($row = mysqli_fetch_assoc($query_transaksi)) {
                                $nama_pelanggan = !empty(trim($row['nama_pelanggan'])) ? $row['nama_pelanggan'] : "Pelanggan Umum";
                                $id_trx = $row['id_transaksi'];
                                $format_tgl_input = date('Y-m-d\TH:i', strtotime($row['tanggal_transaksi']));
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($id_trx); ?></strong></td>
                                    <td><?php echo htmlspecialchars($nama_pelanggan); ?></td>
                                    <td>
                                        <input type="datetime-local" name="trx[<?php echo $id_trx; ?>][tanggal]" class="table-input" value="<?php echo $format_tgl_input; ?>" required>
                                    </td>
                                    <td>
                                        <select name="trx[<?php echo $id_trx; ?>][metode]" class="table-select" required>
                                            <option value="cash" <?php echo ($row['metode_pembayaran'] == 'cash') ? 'selected' : ''; ?>>Cash</option>
                                            <option value="mobile" <?php echo ($row['metode_pembayaran'] == 'mobile') ? 'selected' : ''; ?>>Mobile Banking</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select name="trx[<?php echo $id_trx; ?>][kasir]" class="table-select" required>
                                            <option value="" disabled>Pilih Kasir</option>
                                            <?php 
                                            foreach ($list_kasir as $ksr) {
                                                $selected = ($ksr['id_pegawai'] == $row['id_pegawai']) ? 'selected' : '';
                                                echo "<option value='".$ksr['id_pegawai']."' $selected>".htmlspecialchars($ksr['nama_pegawai'])."</option>";
                                            }
                                            ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="trx[<?php echo $id_trx; ?>][total]" class="table-input" value="<?php echo htmlspecialchars($row['total_bayar']); ?>" required>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
                
                <?php if (mysqli_num_rows($query_transaksi) > 0): ?>
                    <button type="submit" name="simpan_semua_perubahan" class="btn-save">Simpan Perubahan</button>
                <?php endif; ?>
            </form>
            <div class="clear-float"></div>
        </div>
    </div>

</body>
</html>