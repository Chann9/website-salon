<?php
session_start();
include 'koneksi.php';

$error_message = "";

// Proses pengecekan jika kasir menekan tombol "Lanjut"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_search = mysqli_real_escape_string($koneksi, $_POST['search_input']);

    if (!empty($input_search)) {
        // PERBAIKAN QUERY: Menyesuaikan dengan kolom tabel transaksi & pelanggan kamu
        // Kita cari berdasarkan id_transaksi langsung ATAU nama pelanggan yang berelasi via id_pelanggan
        $query_cek = mysqli_query($koneksi, "SELECT t.id_transaksi FROM transaksi t 
                                             LEFT JOIN pelanggan p ON t.id_pelanggan = p.id 
                                             WHERE t.id_transaksi = '$input_search' 
                                             OR p.nama_pertama LIKE '%$input_search%' 
                                             OR p.nama_belakang LIKE '%$input_search%' 
                                             LIMIT 1");

        if (mysqli_num_rows($query_cek) > 0) {
            $hasil = mysqli_fetch_assoc($query_cek);
            $id_transaksi_valid = $hasil['id_transaksi'];
            
            // Oper ke halaman detail booking/transaksi menggunakan parameter id_transaksi yang valid
            header("Location: kasir_detail_booking.php?id=" . urlencode($id_transaksi_valid));
            exit();
        } else {
            $error_message = "ID Transaksi atau Nama Pelanggan tidak ditemukan di database!";
        }
    } else {
        $error_message = "Silakan masukkan ID Transaksi atau Nama terlebih dahulu!";
    }
}
?>
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir - Validasi Booking</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fdfcfb; margin: 0; }
        .kasir-container { max-width: 850px; margin: 60px auto; padding: 0 20px; }
        .dark-brown-card { background-color: #4a3b2c; border-radius: 6px; padding: 50px 40px; text-align: center; color: #ffffff; }
        .card-title { font-size: 22px; font-weight: bold; margin-bottom: 35px; }
        
        .search-booking-input { width: 100%; padding: 14px 25px; background-color: #bfa38a; border: none; border-radius: 30px; font-size: 15px; color: #ffffff; box-sizing: border-box; outline: none; margin-bottom: 30px; text-align: center; }
        .search-booking-input::placeholder { color: #f5eae1; }
        
        .btn-next { background-color: #000000; color: #ffffff; border: none; padding: 12px 40px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; float: right; text-decoration: none; }
        .btn-next:hover { background-color: #222222; }
        .clear-float { clear: both; }
        .nav-links a.active-kasir { color: #ff00cc !important; border-bottom: 2px solid #ff00cc; }
    </style>
    
    <?php if (!empty($error_message)): ?>
    <script>
        alert("<?php echo $error_message; ?>");
    </script>
    <?php endif; ?>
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

    <div class="kasir-container">
        <div class="dark-brown-card">
            <div class="card-title">Masukkan ID Booking atau Nama Pelanggan</div>
            
            <form action="" method="POST">
                <input type="text" name="search_input" class="search-booking-input" placeholder="🔍 Masukkan ID Booking / Nama" required>
                <button type="submit" class="btn-next">Lanjut</button>
                <div class="clear-float"></div>
            </form>
        </div>
    </div>

</body>
</html>