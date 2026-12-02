<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

// =========================================================================
// JIKA ADA DATA MASUK (DARI DETAIL BOOKING ATAU TRANSAKSI BARU), SIMPAN KE SESSION
// =========================================================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
    $_SESSION['checkout_data'] = $_POST;
}

// Amankan data ke variabel lokal agar mudah dibaca
$checkout_data = $_SESSION['checkout_data'] ?? [];
$id_transaksi = $checkout_data['id_transaksi'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Menunggu Pembayaran</title>
<style>
*{ margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif; }
body{ background:#fdfcfb; }
.header{ padding:25px 60px; }
.logo{ font-size:32px; font-weight:bold; color:#8c6239; }
.container{ display:flex; justify-content:center; align-items:center; height:80vh; }
.card{ width:500px; background:white; border-radius:15px; padding:45px; text-align:center; box-shadow:0 2px 12 rgba(0,0,0,.08); }
.card h1{ color:#594230; margin-bottom:20px; }
.card p{ color:#666; margin-bottom:25px; line-height:1.6; }
.status{ display:inline-block; padding:10px 22px; background:#fff5d8; color:#b8860b; border-radius:25px; font-weight:bold; margin-bottom:35px; }
.btn{ display:block; width:100%; text-decoration:none; padding:15px; border-radius:10px; font-weight:bold; margin-bottom:15px; text-align:center;}
.berhasil{ background:#8c6b4f; color:white; border: none; cursor: pointer; font-size: 16px; display:block; width:100%; }
.berhasil:hover{ background:#73553d; }
.gagal{ background:#d9534f; color:white; }
.gagal:hover{ background:#b52b27; }
</style>
</head>
<body>

<div class="header">
    <div class="logo">Salon</div>
</div>

<div class="container">
    <div class="card">
        <h1>Menunggu Pembayaran</h1>
        <p>Silakan pastikan pembayaran telah diterima. Tekan tombol sesuai status pembayaran pelanggan.</p>
        
        <div class="status">Status : Pending</div>

        <form action="kasir_nota.php" method="POST">

            <?php
            foreach($checkout_data as $key=>$value){

                if(is_array($value)){

                    foreach($value as $v){

                        ?>

                        <input
                        type="hidden"
                        name="<?php echo $key; ?>[]"
                        value="<?php echo htmlspecialchars($v); ?>">

                        <?php

                    }

                }else{

                    ?>

                    <input
                    type="hidden"
                    name="<?php echo $key; ?>"
                    value="<?php echo htmlspecialchars($value); ?>">

                    <?php

                }

            }
            ?>

            <button
            type="submit"
            class="btn berhasil">

                ✓ Pembayaran Berhasil

            </button>

        </form>

        <?php if(!empty($id_transaksi)): ?>
            <a href="kasir_detail_booking.php?id=<?php echo urlencode($id_transaksi); ?>" class="btn gagal">✕ Pembayaran Gagal / Kembali</a>
        <?php else: ?>
            <a href="kasir_transaksi_baru.php" class="btn gagal">✕ Pembayaran Gagal / Batal</a>
        <?php endif; ?>
    </div>
</div>

</body>
</html>