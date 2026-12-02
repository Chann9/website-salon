<?php
session_start();
include 'koneksi.php';

/* ==========================
   CEK LOGIN
========================== */
if (!isset($_SESSION['id_pelanggan'])) {
    header("Location: login.php");
    exit;
}

$id_pelanggan = $_SESSION['id_pelanggan'];

/* ==========================
   CEK KERANJANG
========================== */
if (!isset($_SESSION['keranjang']) || count($_SESSION['keranjang']) == 0) {
    header("Location: keranjang.php");
    exit;
}

/* ==========================
   AMBIL DATA LAYANAN
========================== */
$ids = implode(",", $_SESSION['keranjang']);
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM layanan WHERE id IN ($ids) ORDER BY FIELD(id,$ids)"
);

$total = 0;
$total_durasi = 0; 
$ada_hair = false;  
$ada_body = false;  
$data_layanan = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data_layanan[] = $row;
    $total += $row['harga'];
    $total_durasi += $row['durasi']; 

    if (strtolower($row['kategori']) == 'hair') {
        $ada_hair = true;
    }
    if (strtolower($row['kategori']) == 'body') {
        $ada_body = true;
    }
}

/* ==========================
   GENERATE ID TRANSAKSI
========================== */
$id_transaksi = "TRX" . date("ymdHis") . rand(10,99);

/* ==========================
   PROSES CHECKOUT (VALIDASI KUOTA & INTERAKTIF POP-UP)
========================== */
if (isset($_POST['checkout'])) {

    $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $telepon = mysqli_real_escape_string($koneksi, trim($_POST['telepon']));
    $tanggal_treatment = $_POST['tanggal_treatment'];
    $catatan = mysqli_real_escape_string($koneksi, trim($_POST['catatan']));
    
    // Set jam_mulai otomatis berdasarkan jam checkout saat ini
    $jam_mulai = date("H:i:s"); 
    
    // Hitung jam_selesai berdasarkan akumulasi durasi treatment di keranjang
    $jam_selesai = date('H:i:s', strtotime("+$total_durasi minutes", strtotime($jam_mulai)));

    // 1. POP-UP INTERAKTIF: VALIDASI JAM ISTIRAHAT TERAPIS (12.00 - 13.00)
    if ($jam_mulai < "13:00:00" && $jam_selesai > "12:00:00") {
        echo "<script>
            alert('Maaf, akumulasi durasi perawatan terbentur jam istirahat salon (12.00 - 13.00). Silakan lakukan booking di jam lain!'); 
            window.history.back();
        </script>";
        exit;
    }

    // 2. POP-UP INTERAKTIF: VALIDASI TOTAL MAKSIMAL TRANSAKSI SALON (MAKS 15 TRANSAKSI)
    $cek_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE DATE(tanggal_transaksi) = '$tanggal_treatment'");
    $data_total = mysqli_fetch_assoc($cek_total);
    if ($data_total['total'] >= 15) {
        echo "<script>
            alert('Maaf, kuota transaksi salon untuk tanggal " . date('d-m-Y', strtotime($tanggal_treatment)) . " sudah penuh. Silakan pilih tanggal lain!'); 
            window.history.back();
        </script>";
        exit;
    }

    // 3. POP-UP INTERAKTIF: VALIDASI KUOTA PER KATEGORI (HAIR MAKS 20, BODY MAKS 10)
    if ($ada_hair) {
        $cek_hair = mysqli_query($koneksi, "
            SELECT COUNT(DISTINCT dt.id_transaksi) as total_hair 
            FROM detail_transaksi dt
            JOIN transaksi t ON dt.id_transaksi = t.id_transaksi
            JOIN layanan l ON dt.id_layanan = l.id
            WHERE DATE(t.tanggal_transaksi) = '$tanggal_treatment' AND LOWER(l.kategori) = 'hair'
        ");
        $data_hair = mysqli_fetch_assoc($cek_hair);
        if ($data_hair['total_hair'] >= 20) {
            echo "<script>
                alert('Maaf, kuota pemesanan khusus Hair Treatment untuk tanggal ini sudah penuh!'); 
                window.history.back();
            </script>";
            exit;
        }
    }

    if ($ada_body) {
        $cek_body = mysqli_query($koneksi, "
            SELECT COUNT(DISTINCT dt.id_transaksi) as total_body 
            FROM detail_transaksi dt
            JOIN transaksi t ON dt.id_transaksi = t.id_transaksi
            JOIN layanan l ON dt.id_layanan = l.id
            WHERE DATE(t.tanggal_transaksi) = '$tanggal_treatment' AND LOWER(l.kategori) = 'body'
        ");
        $data_body = mysqli_fetch_assoc($cek_body);
        if ($data_body['total_body'] >= 10) {
            echo "<script>
                alert('Maaf, kuota pemesanan khusus Body Treatment untuk tanggal ini sudah penuh!'); 
                window.history.back();
            </script>";
            exit;
        }
    }

    // 4. JIKA LOLOS SEMUA SELEKSI -> EXECUTE INSERT DATABASE
    $tanggal_treatment_lengkap = $tanggal_treatment . " " . $jam_mulai;

    mysqli_query(
        $koneksi,
        "INSERT INTO transaksi
        (
            id_transaksi,
            id_pelanggan,
            id_pegawai,
            tanggal_transaksi,
            metode_pembayaran,
            total_bayar
        )
        VALUES
        (
            '$id_transaksi',
            '$id_pelanggan',
            1,
            '$tanggal_treatment_lengkap',
            'Tunai',
            '$total'
        )"
    );

    foreach($data_layanan as $layanan){
        $id_layanan = $layanan['id'];

        // DISESUAIKAN: Menghapus kolom subtotal/harga agar aman dari SQL Error 1054
        mysqli_query(
            $koneksi,
            "INSERT INTO detail_transaksi
            (
                id_transaksi,
                id_layanan,
                jumlah
            )
            VALUES
            (
                '$id_transaksi',
                '$id_layanan',
                1
            )"
        );
    }

    unset($_SESSION['keranjang']);
    $_SESSION['id_transaksi'] = $id_transaksi;

    header("Location: checkout_berhasil.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Salon - Checkout</title>
<link rel="stylesheet" href="css/style.css">
<style>
.checkout-container{ display:flex; gap:30px; align-items:flex-start; }
.checkout-kiri{ flex:2; }
.checkout-kanan{ flex:1; background:#fff; padding:25px; border-radius:15px; box-shadow:0 2px 10px rgba(0,0,0,.08); }
.card{ background:#fff; padding:20px; border-radius:15px; margin-bottom:20px; box-shadow:0 2px 10px rgba(0,0,0,.08); display:flex; gap:20px; align-items:center; }
.card img{ width:120px; height:120px; object-fit:cover; border-radius:10px; }
.card-info{ flex:1; }
.card-info h3{ margin-bottom:10px; color:#594230; }
.card-info p{ margin:5px 0; color:#666; }
.form-group{ margin-bottom:15px; }
.form-row{ display:flex; gap:20px; margin-bottom:15px; }
.form-row .form-group{ flex:1; margin-bottom:0; }
.form-group label{ display:block; margin-bottom:6px; font-weight:bold; color:#594230; }
.form-group input, .form-group textarea { width:100%; padding:12px; border:1px solid #ddd; border-radius:8px; box-sizing:border-box; font-size:15px; }
.form-group textarea{ resize:vertical; min-height:90px; }
.booking-card{ background:#fff; padding:25px; border-radius:15px; box-shadow:0 2px 10px rgba(0,0,0,.08); }
.booking-card h3{ margin-bottom:20px; color:#222; font-size:28px; }
.booking-grid{ display:grid; grid-template-columns:1fr 1fr; gap:18px; }
.booking-group{ display:flex; flex-direction:column; }
.booking-group.full{ grid-column:1 / 3; }
.booking-group label{ font-size:13px; color:#777; margin-bottom:6px; }
.booking-group input, .booking-group textarea{ background:#b89467; color:white; border:none; border-radius:8px; padding:14px; font-size:15px; outline:none; box-sizing:border-box; }
.booking-group input::placeholder, .booking-group textarea::placeholder{ color:#f4ede5; }
.booking-group textarea{ min-height:120px; resize:none; }
.booking-group input[readonly]{ color:white; }
</style>
</head>
<body>

<nav class="navbar">
<div class="brand-title">Salon</div>
<div class="nav-links">
<a href="home.php">Home</a>
<a href="layanan.php">Layanan</a>
<a href="keranjang.php">Keranjang</a>
<a href="cabang.php">Cabang</a>
<a href="akun.php">Akun</a>
</div>
</nav>

<div class="content-wrapper">
<h2 style="color:#594230; margin-bottom:25px;">Checkout Booking</h2>

<form method="POST">
<div class="checkout-container">

<div class="checkout-kiri">
<?php foreach($data_layanan as $row){ ?>
<div class="card">
<img src="img/<?php echo trim($row['gambar']); ?>">
<div class="card-info">
<h3><?php echo $row['nama_layanan']; ?></h3>
<p>Durasi : <?php echo $row['durasi']; ?> Menit</p>
<p>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
</div>
</div>
<?php } ?>

<div class="booking-card">
<h3>Detail Transaksi</h3>
<div class="booking-grid">

    <div class="booking-group">
        <label>Nama</label>
        <input type="text" name="nama" value="<?php echo isset($_SESSION['pelanggan']) ? $_SESSION['pelanggan']['nama_pertama'].' '.$_SESSION['pelanggan']['nama_belakang'] : 'Pelanggan Uji Coba'; ?>" readonly>
    </div>

    <div class="booking-group">
        <label>Jadwal Treatment</label>
        <input type="date" name="tanggal_treatment" required>
    </div>

    <div class="booking-group">
        <label>Nomor Telepon</label>
        <input type="text" name="telepon" value="<?php echo isset($_SESSION['pelanggan']) ? $_SESSION['pelanggan']['no_telepon'] : '08123456789'; ?>" readonly>
    </div>

    <div class="booking-group">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo isset($_SESSION['pelanggan']) ? $_SESSION['pelanggan']['email'] : 'test@gmail.com'; ?>" readonly>
    </div>

    <div class="booking-group full">
        <label>Instruksi Tambahan (Opsional)</label>
        <textarea name="catatan" placeholder="Tambahkan instruksi jika ada..."></textarea>
    </div>

</div>
</div>
</div>

<div class="checkout-kanan">
<h3 style="margin-bottom:20px; color:#594230;">Ringkasan Booking</h3>
<hr>
<p style="display:flex; justify-content:space-between; margin:15px 0;">
<span>Total</span>
<strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
</p>
<hr>

<h4 style="margin-top:25px; color:#594230;">Metode Pembayaran</h4>
<div style="margin-top:15px; padding:15px; background:#f8f8f8; border-radius:10px; border:1px solid #ddd;">
<p style="font-weight:bold; margin-bottom:10px;">✔ Bayar di Salon</p>
<p style="font-size:14px; color:#666; line-height:1.6;">
Pembayaran dilakukan langsung ketika pelanggan datang ke salon sesuai jadwal treatment yang telah dipilih.
</p>
</div>

<button type="submit" name="checkout" class="btn-primary" style="width:100%; margin-top:25px; padding:15px; font-size:16px;">
Konfirmasi Booking
</button>

</div>
</div>
</form>

</div>
</body>
</html>