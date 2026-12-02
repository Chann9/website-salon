<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

date_default_timezone_set('Asia/Jakarta');
include 'koneksi.php';

// =====================================================
// PROTEKSI: JIKA POST KOSONG, PAKSA AMBIL DARI SESSION
// =====================================================
$source = !empty($_POST) ? $_POST : ($_SESSION['checkout_data'] ?? []);

// Jika benar-benar kosong kedua-duanya, kembalikan ke dashboard kasir agar tidak error blank
if(empty($source)){
    header("Location: kasir_dashboard.php");
    exit();
}

// =====================================================
// DETEKSI MODE TRANSAKSI
// =====================================================
$mode = "baru";
if((isset($source['id_transaksi']) && !empty($source['id_transaksi'])) || isset($source['id_layanan'])){
    $mode = "booking";
}

// =====================================================
// JALUR MODE BARU (MANUAL)
// =====================================================
if($mode == "baru"){
    $nama_pelanggan   = isset($source['nama_pelanggan']) ? mysqli_real_escape_string($koneksi, $source['nama_pelanggan']) : 'Pelanggan Umum';
    $penanggung_jawab = isset($source['penanggung_jawab']) ? mysqli_real_escape_string($koneksi, $source['penanggung_jawab']) : 'Kasir';
    $tanggal          = isset($source['tanggal']) ? $source['tanggal'] : date('Y-m-d');
    $method           = isset($source['method']) ? $source['method'] : 'cash';
    
    $layanan_dipilih  = isset($source['layanan']) ? $source['layanan'] : [];
    $produk_terpilih  = isset($source['produk_terpilih']) ? $source['produk_terpilih'] : [];
} 
// =====================================================
// JALUR MODE BOOKING
// =====================================================
else {
    $id_transaksi = isset($source['id_transaksi'])
    ? mysqli_real_escape_string($koneksi,$source['id_transaksi'])
    : '';

    $id_pegawai = isset($source['id_pegawai'])
        ? mysqli_real_escape_string($koneksi,$source['id_pegawai'])
        : '';

    $id_layanan = $source['id_layanan'] ?? [];

    $id_pegawai_layanan = $source['id_pegawai_layanan'] ?? [];

    $method = $source['metode_pembayaran']
        ?? ($source['method'] ?? 'Tunai');

    $produk_terpilih = $source['produk_id'] ?? [];
    $qty             = $source['produk_qty'] ?? [];
    $method       = $source['metode_pembayaran'] ?? ($source['method'] ?? 'cash');
    
    // Tarik variasi nama array produk tambahan dari detail booking
    $produk_terpilih = $source['produk_id'] ?? ($source['produk_terpilih'] ?? []);
    $qty             = $source['produk_qty'] ?? ($source['qty'] ?? []);

    // AMBIL DATA TRANSAKSI UTAMA JIKA ADA ID TRANSAKSI
    if(!empty($id_transaksi)){
        $q = mysqli_query($koneksi, "
            SELECT t.*, concat(p.nama_pertama, ' ', p.nama_belakang) nama_pelanggan 
            FROM transaksi t 
            LEFT JOIN pelanggan p ON t.id_pelanggan=p.id 
            WHERE t.id_transaksi='$id_transaksi'
        ");
        if($data = mysqli_fetch_assoc($q)){
            $nama_pelanggan = (!empty($data['nama_pelanggan'])) ? $data['nama_pelanggan'] : 'Pelanggan';
        } else {
            $nama_pelanggan = 'Pelanggan';
        }
    } else {
        $nama_pelanggan = 'Pelanggan';
    }

    // AMBIL NAMA KASIR / PEGAWAI
    $penanggung_jawab = "Kasir";
    if(!empty($id_pegawai)){
        $q2 = mysqli_query($koneksi, "SELECT nama_pegawai FROM pegawai WHERE id_pegawai='$id_pegawai'");
        if($d2 = mysqli_fetch_assoc($q2)){
            $penanggung_jawab = $d2['nama_pegawai'];
        }
    }
}

$sub_total = 0;
$item_list = [];

// =====================================================
// PROSES HITUNG TOTAL - JALUR BARU
// =====================================================
if($mode == "baru"){
    foreach($layanan_dipilih as $id){
        $id = mysqli_real_escape_string($koneksi, $id);
        $q = mysqli_query($koneksi, "SELECT nama_item, harga FROM produk_layanan WHERE id_produk='$id'");
        if($d = mysqli_fetch_assoc($q)){
            $sub_total += $d['harga'];
            $item_list[] = [
                'nama' => $d['nama_item'],
                'harga' => $d['harga'],
                'qty' => 1,
                'info' => 'Treatment'
            ];
        }
    }
    foreach($produk_terpilih as $id){
        $id = mysqli_real_escape_string($koneksi, $id);
        $q = mysqli_query($koneksi, "SELECT nama_item, harga FROM produk_layanan WHERE id_produk='$id'");
        if($d = mysqli_fetch_assoc($q)){
            $sub_total += $d['harga'];
            $item_list[] = [
                'nama' => $d['nama_item'],
                'harga' => $d['harga'],
                'qty' => 1,
                'info' => 'Produk'
            ];
        }
    }
} 
// =====================================================
// PROSES HITUNG TOTAL - JALUR BOOKING
// =====================================================
else {
    foreach($id_layanan as $id){

        $id = mysqli_real_escape_string($koneksi,$id);

        $q = mysqli_query($koneksi,"
            SELECT nama_layanan,harga
            FROM layanan
            WHERE id='$id'
        ");

        if($d=mysqli_fetch_assoc($q)){

            $sub_total += $d['harga'];

            $item_list[] = [

                'nama'=>$d['nama_layanan'],
                'harga'=>$d['harga'],
                'qty'=>1,
                'info'=>'Treatment'

            ];

        }

    }

    if(!empty($produk_terpilih)){
        foreach($produk_terpilih as $i => $id){
            if(empty($id)) continue;
            $jumlah = isset($qty[$i]) ? (int)$qty[$i] : 1;
            $id = mysqli_real_escape_string($koneksi, $id);
            
            $q = mysqli_query($koneksi, "SELECT nama_item, harga FROM produk_layanan WHERE id_produk='$id'");
            if($d = mysqli_fetch_assoc($q)){
                $total_harga_produk = $d['harga'] * $jumlah;
                $sub_total += $total_harga_produk;
                $item_list[] = [
                    'nama' => $d['nama_item'],
                    'harga' => $total_harga_produk,
                    'qty' => $jumlah,
                    'info' => 'Produk'
                ];
            }
        }
    }
}

$pajak = $sub_total * 0.10;
$total_akhir = $sub_total + $pajak;
$tanggal_sekarang = date('Y-m-d H:i:s');
$metode_db = ($method == "mobile" || $method == "Transfer") ? "Transfer" : "Tunai";

// =====================================================
// EKSEKUSI SIMPAN / UPDATE DATABASE
// =====================================================
if($mode == "baru"){
    $no_nota = "TRX".date("YmdHis");
    $id_pegawai_val = "NULL";
    if(!empty($penanggung_jawab)){
        $q_peg = mysqli_query($koneksi, "SELECT id_pegawai FROM pegawai WHERE nama_pegawai='$penanggung_jawab'");
        if($d_peg = mysqli_fetch_assoc($q_peg)){
            $id_pegawai_val = "'".$d_peg['id_pegawai']."'";
        }
    }

    mysqli_query($koneksi, "
        INSERT INTO transaksi (id_transaksi, id_pelanggan, id_pegawai, tanggal_transaksi, tanggal_treatment, total_bayar, metode_pembayaran, status)
        VALUES ('$no_nota', 11, $id_pegawai_val, '$tanggal_sekarang', '$tanggal', '$total_akhir', '$metode_db', 'Selesai')
    ");

    foreach($produk_terpilih as $id){
        $id = mysqli_real_escape_string($koneksi, $id);
        mysqli_query($koneksi, "UPDATE produk_layanan SET stok=stok-1 WHERE id_produk='$id'");
    }
} else {
    $no_nota = $id_transaksi;
    $id_pegawai_val = !empty($id_pegawai) ? "'$id_pegawai'" : "NULL";
    
    mysqli_query($koneksi, "
        UPDATE transaksi 
        SET id_pegawai=$id_pegawai_val, total_bayar='$total_akhir', metode_pembayaran='$metode_db', status='Selesai' 
        WHERE id_transaksi='$id_transaksi'
    ");

    // ======================================
// SIMPAN PEGAWAI YANG MENGERJAKAN LAYANAN
// ======================================

foreach($id_layanan as $i=>$id){

    $id = mysqli_real_escape_string($koneksi,$id);

    $pegawai_layanan =
        $id_pegawai_layanan[$i] ?? '';

    if($pegawai_layanan=="")
        continue;

    $pegawai_layanan =
        mysqli_real_escape_string(
            $koneksi,
            $pegawai_layanan
        );

    mysqli_query(

        $koneksi,

        "UPDATE detail_transaksi
        SET id_pegawai='$pegawai_layanan'
        WHERE id_transaksi='$id_transaksi'
        AND id_layanan='$id'"

    );

}

    if(!empty($produk_terpilih)){
        foreach($produk_terpilih as $i => $id){
            if(empty($id)) continue;
            $jumlah = isset($qty[$i]) ? (int)$qty[$i] : 1;
            $id = mysqli_real_escape_string($koneksi, $id);
            mysqli_query($koneksi, "UPDATE produk_layanan SET stok=stok-$jumlah WHERE id_produk='$id'");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Nota Pembayaran</title>
<style>
body{ margin:0; font-family:Arial,sans-serif; background:#fdfcfb; }
.nota-wrapper{ display:flex; justify-content:center; padding:40px; }
.nota{ width:380px; background:#b89467; color:white; border-radius:10px; padding:25px; box-shadow:0 4px 12px rgba(0,0,0,.15); }
.nota h2{ text-align:center; margin:0; }
.nota-id{ text-align:center; font-size:13px; margin-top:5px; margin-bottom:20px; }
.garis{ border-top:1px dashed rgba(255,255,255,.8); margin:15px 0; }
.row{ display:flex; justify-content:space-between; margin-bottom:8px; font-size:14px; }
.item{ display:flex; justify-content:space-between; margin-bottom:4px; }
.item small{ color:#eee; }
.total{ font-weight:bold; font-size:15px; }
.btn{ display:block; width:100%; margin-top:20px; text-align:center; text-decoration:none; background:#222; color:white; padding:14px; border-radius:8px; font-weight:bold; }
.btn:hover{ background:#111; }
.footer{ text-align:center; margin-top:20px; font-size:13px; }
</style>
</head>
<body>

<div class="nota-wrapper">
    <div class="nota">
        <h2>Transaksi Berhasil</h2>
        <div class="nota-id"><?php echo htmlspecialchars($no_nota); ?></div>
        
        <div class="garis"></div>
        <div class="row"><span>Nama Pelanggan</span><span><?php echo htmlspecialchars($nama_pelanggan); ?></span></div>
        <div class="row"><span>Kasir</span><span><?php echo htmlspecialchars($penanggung_jawab); ?></span></div>
        <div class="row"><span>Waktu</span><span><?php echo $tanggal_sekarang; ?></span></div>
        <div class="row"><span>Pembayaran</span><span><?php echo $metode_db; ?></span></div>
        <div class="garis"></div>

        <?php
        $jumlah_item = 0;
        foreach($item_list as $item){
            $jumlah_item += $item['qty'];
        ?>
            <div class="item">
                <span><?php echo htmlspecialchars($item['nama']); ?></span>
                <span>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></span>
            </div>
            <small>
                <?php echo $item['info']; ?>
                <?php if($item['qty'] > 1) { echo " (x".$item['qty'].")"; } ?>
            </small>
            <br>
        <?php } ?>

        <div class="garis"></div>
        <div class="row"><span>Total Item</span><span><?php echo $jumlah_item; ?></span></div>
        <div class="garis"></div>
        
        <div class="row"><span>Subtotal</span><span>Rp <?php echo number_format($sub_total, 0, ',', '.'); ?></span></div>
        <div class="row"><span>Pajak (10%)</span><span>Rp <?php echo number_format($pajak, 0, ',', '.'); ?></span></div>
        <div class="row total"><span>Total</span><span>Rp <?php echo number_format($total_akhir, 0, ',', '.'); ?></span></div>
        
        <div class="garis"></div>
        <div class="footer">
            Terima kasih telah menggunakan jasa kami<br><br>
            <b>Salon</b>
        </div>
        <a href="kasir_dashboard.php" class="btn">Selesai</a>
    </div>
</div>

</body>
</html>
<?php 
// SESSION DIBERSIHKAN TOTAL DI SINI SETELAH NOTA SELESAI DICETAK
unset($_SESSION['checkout_data']); 
?>