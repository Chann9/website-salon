<?php
session_start();
include 'koneksi.php';

// Set zona waktu lokal komputer
date_default_timezone_set('Asia/Jakarta');
$tanggal_sekarang = date('Y-m-d');
$tanggal_tampil   = date('d-m-Y');

// PROSES SIMPAN ABSENSI
if (isset($_POST['simpan_absen'])) {
    if (!empty($_POST['status'])) {
        foreach ($_POST['status'] as $id_pegawai => $status_absen) {
            $id_pegawai   = mysqli_real_escape_string($koneksi, $id_pegawai);
            $status_absen = mysqli_real_escape_string($koneksi, $status_absen);
            
            // Cek apakah hari ini pegawai tersebut sudah diabsen
            $cek_absen = mysqli_query($koneksi, "SELECT id_absen FROM absen WHERE id_pegawai = '$id_pegawai' AND tanggal = '$tanggal_sekarang'");
            
            if (mysqli_num_rows($cek_absen) > 0) {
                // Update jika data sudah ada (jam_masuk akan otomatis terupdate ke waktu sekarang jika ada perubahan)
                mysqli_query($koneksi, "UPDATE absen SET status = '$status_absen' WHERE id_pegawai = '$id_pegawai' AND tanggal = '$tanggal_sekarang'");
            } else {
                // Insert murni (kolom jam_masuk akan terisi otomatis oleh DEFAULT CURRENT_TIMESTAMP dari database)
                mysqli_query($koneksi, "INSERT INTO absen (id_pegawai, tanggal, status) VALUES ('$id_pegawai', '$tanggal_sekarang', '$status_absen')");
            }
        }
        echo "<script>alert('Data absensi pegawai berhasil disimpan!'); window.location='absen_pegawai.php';</script>";
        exit;
    }
}

// AMBIL DATA SELURUH PEGAWAI UNTUK TABEL
$query_pegawai = mysqli_query($koneksi, "SELECT 
                    id_pegawai, 
                    nama_pegawai,
                    CASE 
                        WHEN id_pegawai LIKE 'KSR%' THEN 'Kasir'
                        WHEN id_pegawai LIKE 'ADM%' THEN 'Administrator'
                        WHEN id_pegawai LIKE 'STF%' THEN 'Staff Perawatan'
                        ELSE 'Umum'
                    END AS divisi
                  FROM pegawai ORDER BY id_pegawai ASC");
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <title>Kasir - Absen Pegawai</title>
    <link rel="stylesheet" href="css/style.css" />
    <style>
      body {
        font-family: Arial, sans-serif;
        background-color: #fdfcfb;
        margin: 0;
      }
      .absen-container {
        max-width: 1000px;
        margin: 40px auto;
        padding: 0 20px;
      }
      .page-header-title {
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 25px;
        color: #333;
      }
      .absen-card-box {
        background-color: #a38463;
        border-radius: 4px;
        padding: 20px;
        color: #ffffff;
      }
      .date-badge-header {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 15px;
      }
      .table-absen {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background-color: #ffffff;
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 20px;
      }
      .table-absen th {
        background-color: #d1c2b0;
        color: #333;
        padding: 12px;
        font-size: 13px;
        text-align: center;
        font-weight: bold;
        border-bottom: 1px solid #bfa38a;
      }
      .table-absen td {
        padding: 14px;
        color: #333;
        font-size: 13px;
        text-align: center;
        border-bottom: 1px solid #e8e8e8;
      }
      .table-absen input[type="radio"] {
        transform: scale(1.4);
        cursor: pointer;
      }
      .nav-links a.active-kasir {
        color: #ff00cc !important;
        border-bottom: 2px solid #ff00cc;
      }
      .btn-submit-absen {
        background-color: #000000;
        color: #ffffff;
        border: none;
        padding: 14px 30px;
        font-size: 14px;
        font-weight: bold;
        border-radius: 4px;
        cursor: pointer;
        display: block;
        width: 100%;
        box-sizing: border-box;
      }
      .btn-submit-absen:hover {
        background-color: #222222;
      }
    </style>
  </head>
  <body>
    <nav class="navbar">
      <div class="brand-title" style="margin-bottom: 0">Salon</div>
      <div class="nav-links">
        <a href="kasir_dashboard.php">Home</a>
        <a href="kasir_pilih_booking.php">Buat Transaksi</a>
        <a href="absen_pegawai.php" class="active-kasir">Absen Pegawai</a>
        <a href="logout.php">Keluar</a>
      </div>
    </nav>

    <div class="absen-container">
      <div class="page-header-title">Absen</div>

      <div class="absen-card-box">
        <div class="date-badge-header"><?php echo $tanggal_tampil; ?></div>

        <form action="absen_pegawai.php" method="POST">
            <table class="table-absen">
              <thead>
                <tr>
                  <th>Nama Pegawai</th>
                  <th style="background-color: #c8b9a6">ID Pegawai</th>
                  <th>Divisi</th>
                  <th>Absen (Izin)</th>
                  <th>Hadir</th>
                  <th>Cuti</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                if ($query_pegawai && mysqli_num_rows($query_pegawai) > 0) {
                    while ($row = mysqli_fetch_assoc($query_pegawai)) {
                        $id_peg = $row['id_pegawai'];
                        
                        $query_status_hari_ini = mysqli_query($koneksi, "SELECT status FROM absen WHERE id_pegawai = '$id_peg' AND tanggal = '$tanggal_sekarang'");
                        $data_absen_hari_ini = mysqli_fetch_assoc($query_status_hari_ini);
                        $status_terpilih = $data_absen_hari_ini['status'] ?? 'Hadir';
                ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['nama_pegawai']); ?></td>
                  <td><?php echo htmlspecialchars($id_peg); ?></td>
                  <td><?php echo htmlspecialchars($row['divisi']); ?></td>
                  
                  <td>
                    <input type="radio" name="status[<?php echo $id_peg; ?>]" value="Izin" <?php echo ($status_terpilih == 'Izin') ? 'checked' : ''; ?> />
                  </td>
                  <td>
                    <input type="radio" name="status[<?php echo $id_peg; ?>]" value="Hadir" <?php echo ($status_terpilih == 'Hadir') ? 'checked' : ''; ?> />
                  </td>
                  <td>
                    <input type="radio" name="status[<?php echo $id_peg; ?>]" value="Cuti" <?php echo ($status_terpilih == 'Cuti') ? 'checked' : ''; ?> />
                  </td>
                </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center;'>Tidak ada data karyawan ditemukan.</td></tr>";
                }
                ?>
              </tbody>
            </table>
            
            <button type="submit" name="simpan_absen" class="btn-submit-absen">💾 Simpan Data Absensi</button>
        </form>
      </div>
    </div>
  </body>
</html>