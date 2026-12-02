<?php
session_start();
include 'koneksi.php';

// Ambil tanggal hari ini untuk catatan database
$hari_ini = date('Y-m-d');
$format_hari_ini = date('d-m-Y');

$pesan = "";
$status_pesan = "";
$habis_simpan = false; // Indikator untuk nge-reset tampilan ceklis

// PROSES SIMPAN ABSEN MASSAL JIKA TOMBOL SIMPAN DIKLIK
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['simpan_absen_massal'])) {
    if (!empty($_POST['status_absen'])) {
        foreach ($_POST['status_absen'] as $id_peg => $status_pilihan) {
            $id_peg         = mysqli_real_escape_string($koneksi, $id_peg);
            $status_pilihan = mysqli_real_escape_string($koneksi, $status_pilihan);
            
            // 1. KELOLA TABEL ABSEN (Histori Harian)
            $cek = mysqli_query($koneksi, "SELECT * FROM absen WHERE id_pegawai = '$id_peg' AND tanggal = '$hari_ini'");
            if (mysqli_num_rows($cek) > 0) {
                mysqli_query($koneksi, "UPDATE absen SET status = '$status_pilihan' WHERE id_pegawai = '$id_peg' AND tanggal = '$hari_ini'");
            } else {
                $jam_sekarang = date('H:i:s');
                mysqli_query($koneksi, "INSERT INTO absen (id_pegawai, tanggal, jam_masuk, status) VALUES ('$id_peg', '$hari_ini', '$jam_sekarang', '$status_pilihan')");
            }

            // 2. KELOLA TABEL PEGAWAI (Update langsung kolom kehadiran)
            // Asumsi: Nama kolom di tabel pegawai kamu adalah 'kehadiran'
            mysqli_query($koneksi, "UPDATE pegawai SET kehadiran = '$status_pilihan' WHERE id_pegawai = '$id_peg'");
        }
        $pesan = "Catatan absen pegawai berhasil disimpan dan disinkronkan!";
        $status_pesan = "sukses";
        $habis_simpan = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir - Catatan Absen Pegawai</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #fdfcfb; margin: 0; }
        .kasir-container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .main-title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 25px; }
        
        /* Navbar Style */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 25px 60px; background-color: #fff; box-shadow: 0 2px 15px rgba(0,0,0,0.02); }
        .brand-title { font-family: 'Times New Roman', serif; font-size: 32px; font-weight: bold; color: #8c6239; text-decoration: none; }
        .nav-links { display: flex; gap: 35px; list-style: none; align-items: center; }
        .nav-links a { text-decoration: none; font-size: 16px; color: #555; font-weight: 500; }
        .nav-links a.active-kasir { color: #ff00cc !important; border-bottom: 2px solid #ff00cc; }

        /* Box Utama Cokelat */
        .kasir-box { background-color: #a38463; border-radius: 4px; padding: 25px; color: #ffffff; }
        .box-header { margin-bottom: 20px; }
        .box-title { font-size: 18px; font-weight: bold; margin: 0; text-transform: uppercase; letter-spacing: 1px; }
        
        /* Tabel Data Absen */
        .table-kasir { width: 100%; border-collapse: separate; border-spacing: 0; background-color: #ffffff; border-radius: 4px; overflow: hidden; margin-bottom: 20px; }
        .table-kasir th { background-color: #d1c2b0; color: #333; padding: 14px; font-size: 13px; font-weight: bold; text-align: center; }
        .table-kasir td { padding: 14px; color: #333; font-size: 13px; text-align: center; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        
        /* Trik CSS Radio Custom Kotak Ceklis Minimalis */
        .custom-check { display: inline-block; position: relative; width: 24px; height: 24px; cursor: pointer; }
        .custom-check input { opacity: 0; width: 0; height: 0; position: absolute; }
        .checkmark { position: absolute; top: 0; left: 0; height: 24px; width: 24px; background-color: #fff; border: 2px solid #aaa; border-radius: 3px; transition: all 0.2s; }
        .custom-check:hover input ~ .checkmark { border-color: #666; }
        
        /* Warna Tanda Ceklis Berdasarkan Status */
        .custom-check input[value="Hadir"]:checked ~ .checkmark { background-color: #4CAF50; border-color: #4CAF50; }
        .custom-check input[value="Sakit"]:checked ~ .checkmark { background-color: #ff9800; border-color: #ff9800; }
        .custom-check input[value="Izin"]:checked ~ .checkmark { background-color: #9c27b0; border-color: #9c27b0; }
        .custom-check input[value="Cuti"]:checked ~ .checkmark { background-color: #2196F3; border-color: #2196F3; }
        
        .checkmark:after { content: ""; position: absolute; display: none; }
        .custom-check input:checked ~ .checkmark:after { display: block; }
        .custom-check .checkmark:after { left: 8px; top: 3px; width: 5px; height: 11px; border: solid white; border-width: 0 2px 2px 0; transform: rotate(45deg); }

        /* Notifikasi Alert */
        .alert { padding: 12px 20px; border-radius: 4px; margin-bottom: 20px; font-size: 14px; font-weight: bold; }
        .alert-sukses { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }

        /* Tombol Simpan */
        .btn-save-absen { background-color: #000000; color: #ffffff; border: none; padding: 12px 35px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; float: right; transition: 0.2s; }
        .btn-save-absen:hover { background-color: #222222; }
        .clear-float { clear: both; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand-title" style="margin-bottom:0;">Salon</div>
        <div class="nav-links">
            <a href="kasir_dashboard.php">Home</a>
            <a href="kasir_pilih_booking.php">Buat Transaksi</a>
            <a href="absen_pegawai.php" class="active-kasir">Absen Pegawai</a>
            <a href="logout.php">Keluar</a>
        </div>
    </nav>

    <div class="kasir-container">
        <div class="main-title">Catatan Absen Pegawai</div>

        <?php if (!empty($pesan)): ?>
            <div class="alert alert-<?php echo $status_pesan; ?>">
                ✓ <?php echo $pesan; ?>
            </div>
        <?php endif; ?>

        <div class="kasir-box">
            <div class="box-header">
                <h3 class="box-title"><?php echo $format_hari_ini; ?></h3>
            </div>
            
            <form action="" method="POST">
                <table class="table-kasir">
                    <thead>
                        <tr>
                            <th>Nama Pegawai</th>
                            <th>ID Pegawai</th>
                            <th>Divisi</th>
                            <th style="color: #388e3c;">Hadir</th>
                            <th style="color: #ff9800;">Sakit</th>
                            <th style="color: #9c27b0;">Izin</th>
                            <th style="color: #1976d2;">Cuti</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Ambil daftar seluruh pegawai
                        $query_pegawai = mysqli_query($koneksi, "SELECT id_pegawai, nama_pegawai, divisi FROM pegawai ORDER BY nama_pegawai ASC");
                        
                        if (mysqli_num_rows($query_pegawai) == 0) {
                            echo "<tr><td colspan='7' style='text-align:center; padding:20px;'>Belum ada data pegawai di database.</td></tr>";
                        } else {
                            while ($peg = mysqli_fetch_assoc($query_pegawai)) {
                                $id_p = $peg['id_pegawai'];
                                
                                // Jika BARU SAJA klik simpan, paksa status kosong. 
                                // Jika TIDAK, ambil riwayat asli dari DB seperti biasa.
                                if ($habis_simpan) {
                                    $status_aktif = "";
                                } else {
                                    $cek_status = mysqli_query($koneksi, "SELECT status FROM absen WHERE id_pegawai = '$id_p' AND tanggal = '$hari_ini'");
                                    $data_status = mysqli_fetch_assoc($cek_status);
                                    $status_aktif = isset($data_status['status']) ? $data_status['status'] : "";
                                }
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($peg['nama_pegawai']); ?></td>
                                    <td><strong><?php echo htmlspecialchars($id_p); ?></strong></td>
                                    <td style="text-transform: capitalize;"><?php echo htmlspecialchars($peg['divisi']); ?></td>
                                    
                                    <td>
                                        <label class="custom-check">
                                            <input type="radio" name="status_absen[<?php echo $id_p; ?>]" value="Hadir" <?php echo ($status_aktif == 'Hadir') ? 'checked' : ''; ?> required>
                                            <span class="checkmark"></span>
                                        </label>
                                    </td>
                                    
                                    <td>
                                        <label class="custom-check">
                                            <input type="radio" name="status_absen[<?php echo $id_p; ?>]" value="Sakit" <?php echo ($status_aktif == 'Sakit') ? 'checked' : ''; ?>>
                                            <span class="checkmark"></span>
                                        </label>
                                    </td>

                                    <td>
                                        <label class="custom-check">
                                            <input type="radio" name="status_absen[<?php echo $id_p; ?>]" value="Izin" <?php echo ($status_aktif == 'Izin') ? 'checked' : ''; ?>>
                                            <span class="checkmark"></span>
                                        </label>
                                    </td>
                                    
                                    <td>
                                        <label class="custom-check">
                                            <input type="radio" name="status_absen[<?php echo $id_p; ?>]" value="Cuti" <?php echo ($status_aktif == 'Cuti') ? 'checked' : ''; ?>>
                                            <span class="checkmark"></span>
                                        </label>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
                
                <button type="submit" name="simpan_absen_massal" class="btn-save-absen">Simpan Absen</button>
                <div class="clear-float"></div>
            </form>
        </div>
    </div>

</body>
</html>