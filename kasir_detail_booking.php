<?php
session_start();
include 'koneksi.php';

// 1. Ambil ID Transaksi dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID Transaksi tidak ditemukan!'); window.location='kasir_validasi_booking.php';</script>";
    exit;
}

$id_transaksi = mysqli_real_escape_string($koneksi, $_GET['id']);

// 2. QUERY UTAMA: Mengambil data dari tabel transaksi & pelanggan
$query_transaksi = mysqli_query($koneksi, "SELECT 
                    t.id_transaksi,
                    t.tanggal_transaksi,
                    t.tanggal_treatment,
                    t.total_bayar,
                    t.id_pegawai,
                    t.id_pelanggan,
                    CONCAT(p.nama_pertama, ' ', p.nama_belakang) AS nama_pelanggan
                  FROM transaksi t
                  LEFT JOIN pelanggan p ON t.id_pelanggan = p.id
                  WHERE t.id_transaksi = '$id_transaksi'");

$data = mysqli_fetch_assoc($query_transaksi);

if (!$data) {
    echo "<script>alert('Data transaksi tidak ditemukan!'); window.location='kasir_validasi_booking.php';</script>";
    exit;
}

// ==============================
// Ambil layanan yang dibooking
// ==============================

$query_detail = mysqli_query($koneksi,"
SELECT
dt.id_layanan,
l.nama_layanan,
l.harga
FROM detail_transaksi dt
JOIN layanan l
ON dt.id_layanan=l.id
WHERE dt.id_transaksi='$id_transaksi'
");

$detail_layanan=[];

while($row=mysqli_fetch_assoc($query_detail)){
    $detail_layanan[]=$row;
}

$total_biaya=$data['total_bayar'];

// =====================================
// Semua layanan (dipakai kalau kasir ingin ubah layanan)
// =====================================

$array_layanan=[];

$query_all_layanan=mysqli_query($koneksi,"
SELECT
id,
nama_layanan,
harga
FROM layanan
ORDER BY nama_layanan
");

while($row=mysqli_fetch_assoc($query_all_layanan)){
    $array_layanan[]=$row;
}

// 4. PEGAWAI (KASIR ONLY): Memfilter pegawai divisi Kasir (KSR)
$query_pegawai = mysqli_query($koneksi, "SELECT id_pegawai, nama_pegawai FROM pegawai WHERE id_pegawai LIKE 'KSR%' ORDER BY nama_pegawai ASC");
// =====================================
// Pegawai Hair & Body Specialist
// =====================================

$array_spesialis = [];

$query_spesialis = mysqli_query($koneksi,"
SELECT
kp.id_layanan,
p.id_pegawai,
p.nama_pegawai
FROM keahlian_pegawai kp
JOIN pegawai p
ON kp.id_pegawai=p.id_pegawai
ORDER BY p.nama_pegawai
");

while($row=mysqli_fetch_assoc($query_spesialis)){

    $array_spesialis[$row['id_layanan']][]=$row;

}
// 5. AMBIL DATA PRODUK ASLI DARI TABEL produk_layanan
$array_produk = [];
$query_produk = mysqli_query($koneksi, "SELECT id_produk, nama_item, harga FROM produk_layanan ORDER BY nama_item ASC");
if ($query_produk) {
    while ($row_p = mysqli_fetch_assoc($query_produk)) {
        $array_produk[] = [
            'id_produk' => $row_p['id_produk'],
            'nama_produk' => $row_p['nama_item'],
            'harga' => $row_p['harga']
        ];
    }
}

// Format Tanggal Pelaksanaan
$tanggal_tampil = !empty($data['tanggal_transaksi']) ? $data['tanggal_transaksi'] : $data['tanggal_treatment'];
$tanggal_format = date('d-m-Y H:i', strtotime($tanggal_tampil));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir - Detail Transaksi</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fdfcfb; margin: 0; }
        .form-transaksi-container { max-width: 850px; margin: 40px auto; padding: 0 20px; }
        .kasir-dark-box { background-color: #4a3b2c; border-radius: 6px; padding: 40px; color: #ffffff; box-sizing: border-box; }
        .box-main-title { text-align: center; font-size: 22px; font-weight: bold; margin-bottom: 35px; }
        
        .input-row-group { margin-bottom: 20px; }
        .input-row-group label { font-size: 14px; display: block; margin-bottom: 8px; color: #f5eae1; }
        .input-row-group input, .input-row-group select { width: 100%; padding: 14px; background-color: #bfa38a; border: none; border-radius: 6px; font-size: 14px; color: #ffffff; box-sizing: border-box; outline: none; }
        .input-row-group select option { background-color: #4a3b2c; color: #ffffff; }
        
        /* Header Box untuk pemisah section */
        .treatment-header-box { display: flex; justify-content: space-between; align-items: center; width: 100%; padding: 10px 15px; background-color: #bfa38a; border-radius: 6px; font-size: 14px; font-weight: bold; box-sizing: border-box; margin-bottom: 10px; color: #ffffff; }
        .btn-edit-layanan { background-color: #000000; color: #ffffff; border: none; padding: 4px 10px; font-size: 11px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-edit-layanan:hover { background-color: #222222; }
        
        .treatment-list-text { font-size: 16px; padding-left: 10px; margin-bottom: 25px; color: #fdfcfb; font-weight: bold; }

        .product-section { margin-bottom: 30px; margin-top: 25px; }
        .product-add-bar { display: flex; justify-content: space-between; align-items: center; width: 100%; padding: 14px; background-color: #bfa38a; border-radius: 6px; box-sizing: border-box; margin-bottom: 15px; color: #f5eae1; font-size: 14px; }
        .icon-plus-btn { background: #000000; padding: 8px 16px; border-radius: 4px; font-size: 13px; cursor: pointer; font-weight: bold; color: #ffffff; border: none; }
        .icon-plus-btn:hover { background: #222222; }
        
        .product-item-row { display: flex; gap: 10px; margin-bottom: 10px; align-items: center; }
        .product-item-row select { flex: 2; padding: 12px; background-color: #bfa38a; border: none; border-radius: 6px; color: white; outline: none; }
        .product-item-row input { flex: 1; padding: 12px; background-color: #bfa38a; border: none; border-radius: 6px; color: white; text-align: center; outline: none; }
        .btn-remove-product { background-color: #ff4d4d; color: white; border: none; padding: 12px 18px; border-radius: 6px; cursor: pointer; font-weight: bold; }

        .payment-actions-flex { display: flex; gap: 40px; margin-top: 30px; }
        .btn-pay-method { flex: 1; padding: 14px; font-size: 15px; font-weight: bold; color: #ffffff; background-color: #000000; border: none; border-radius: 6px; cursor: pointer; text-align: center; text-decoration: none; }
        .btn-pay-method:hover { background-color: #222222; }
        
        .nav-links a.active-kasir { color: #ff00cc !important; border-bottom: 2px solid #ff00cc; }
    </style>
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

    <div class="form-transaksi-container">
        <div class="kasir-dark-box">
            <div class="box-main-title">Detail Transaksi Pelanggan</div>
            
            <form action="menunggu_pembayaran.php" method="POST">
                <input type="hidden" name="asal" value="booking">
                <div class="input-row-group">
                    <label>Nama Pelanggan :</label>
                    <input type="text" value="<?php echo htmlspecialchars($data['nama_pelanggan'] ?? 'Pelanggan Umum'); ?>" readonly>
                </div>
                
                <div class="treatment-header-box">
                    <span>Layanan / Treatment Yang Dipesan</span>
                    <button type="button" class="btn-edit-layanan" id="btn-toggle-layanan" onclick="aktifkanModeEditLayanan()">✏️ Ubah Layanan</button>
                </div>

                <div id="wrapper-layanan-input">

                <?php foreach($detail_layanan as $layanan){ ?>

                <div style="background:#5b4a39;
                padding:15px;
                border-radius:8px;
                margin-bottom:15px;">

                <input
                type="hidden"
                name="id_layanan[]"
                value="<?php echo $layanan['id_layanan']; ?>">

                <div style="font-weight:bold;
                margin-bottom:10px;">

                <?php echo $layanan['nama_layanan']; ?>

                </div>

                <div style="margin-bottom:10px;">

                Rp <?php echo number_format($layanan['harga'],0,",","."); ?>

                </div>

                <label>Pegawai yang mengerjakan :</label>

                <select
                name="pegawai_layanan[]"
                required>

                <option value="">-- Pilih Pegawai --</option>

                <?php

                if(isset($array_spesialis[$layanan['id_layanan']])){

                foreach($array_spesialis[$layanan['id_layanan']] as $pg){

                ?>

                <option
                value="<?php echo $pg['id_pegawai']; ?>">

                <?php

                echo $pg['nama_pegawai'];

                ?>

                </option>

                <?php

                }

                }

                ?>

                </select>

                </div>

                <?php } ?>

                </div>
                
                <div class="treatment-header-box">Kode / ID Transaksi</div>
                <div class="treatment-list-text" style="margin-bottom: 25px;"><?php echo htmlspecialchars($data['id_transaksi']); ?></div>
                
                <div class="treatment-header-box">Total Biaya Perawatan</div>
                <div id="tampilan-total-bayar" style="font-size:18px; font-weight:bold; margin: 10px 0 25px 10px; color: #fdfcfb;">
                    Rp <?php echo number_format($total_biaya, 0, ',', '.'); ?>
                </div>
                <input type="hidden" name="total_bayar" id="total_bayar_input" value="<?php echo htmlspecialchars($total_biaya); ?>">
                
                <div class="input-row-group">
                    <label>Penanggung Jawab Kasir:</label>
                    <select name="id_pegawai" required>
                        <option value="">-- Pilih Kasir --</option>
                        <?php 
                        if ($query_pegawai && mysqli_num_rows($query_pegawai) > 0) {
                            while ($row_g = mysqli_fetch_assoc($query_pegawai)) {
                                $selected = ($data['id_pegawai'] == $row_g['id_pegawai']) ? 'selected' : '';
                                echo "<option value='".htmlspecialchars($row_g['id_pegawai'])."' $selected>".htmlspecialchars($row_g['nama_pegawai'])." (".htmlspecialchars($row_g['id_pegawai']).")</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="input-row-group">
                    <label>Tanggal Pelaksanaan:</label>
                    <input type="text" value="<?php echo $tanggal_format; ?>" readonly>
                </div>
                
                <div class="product-section">
                    <div class="product-add-bar">
                        <span>Produk/Layanan Tambahan yang Digunakan:</span>
                        <button type="button" class="icon-plus-btn" id="add-product-btn">➕ Tambah</button>
                    </div>
                    <div id="product-list-container"></div>
                </div>
                
                <div class="payment-actions-flex">
                    <button type="submit" name="metode_pembayaran" value="Tunai" class="btn-pay-method">Cash (Tunai)</button>
                    <button type="submit" name="metode_pembayaran" value="Transfer" class="btn-pay-method">Transfer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Array Data Layanan dari PHP untuk JavaScript
        const dataSemuaLayanan = <?php echo json_encode($array_layanan); ?>;
        const idLayananAwal = "<?php echo $id_layanan_default; ?>";

        // Fungsi merubah teks bookingan menjadi dropdown pilihan ketika tombol "Ubah Layanan" diklik
        function aktifkanModeEditLayanan() {
            const wrapper = document.getElementById('wrapper-layanan-input');
            
            let selectHtml = `<select name="id_layanan" id="select_layanan_dinamis" required onchange="updateHargaLayananBaru()">`;
            selectHtml += `<option value="">-- Pilih Layanan Baru --</option>`;
            
            dataSemuaLayanan.forEach(lay => {
                const isSelected = (lay.id == idLayananAwal) ? 'selected' : '';
                selectHtml += `<option value="${lay.id}" data-harga="${lay.harga}" ${isSelected}>${lay.nama_layanan} (Rp ${parseInt(lay.harga).toLocaleString('id-ID')})</option>`;
            });
            selectHtml += `</select>`;
            
            // Terapkan element dropdown ke HTML
            wrapper.innerHTML = selectHtml;
            
            // Sembunyikan/hilangkan tombol ubah layanan karena sudah masuk mode edit
            document.getElementById('btn-toggle-layanan').style.display = 'none';
        }

        // Fungsi sinkronisasi total biaya ketika item di dropdown baru dipilih
        function updateHargaLayananBaru() {
            const selectLayanan = document.getElementById('select_layanan_dinamis');
            const selectedOption = selectLayanan.options[selectLayanan.selectedIndex];
            const harga = selectedOption.getAttribute('data-harga') || 0;
            
            document.getElementById('tampilan-total-bayar').innerText = "Rp " + parseInt(harga).toLocaleString('id-ID');
            document.getElementById('total_bayar_input').value = harga;
        }

        // Handle Penambahan Tambah Produk Dinamis
        const daftarProduk = <?php echo json_encode($array_produk); ?>;
        const container = document.getElementById('product-list-container');
        const btnAdd = document.getElementById('add-product-btn');

        btnAdd.addEventListener('click', function() {
            const row = document.createElement('div');
            row.className = 'product-item-row';

            let selectHtml = `<select name="produk_id[]" required>`;
            selectHtml += `<option value="">-- Pilih Item --</option>`;
            if(daftarProduk.length > 0) {
                daftarProduk.forEach(prod => {
                    selectHtml += `<option value="${prod.id_produk}">${prod.nama_produk} (Rp ${parseFloat(prod.harga).toLocaleString('id-ID')})</option>`;
                });
            }
            selectHtml += `</select>`;

            row.innerHTML = `
                ${selectHtml}
                <input type="number" name="produk_qty[]" min="1" value="1" placeholder="Qty" required style="width: 80px;">
                <button type="button" class="btn-remove-product">X</button>
            `;

            row.querySelector('.btn-remove-product').addEventListener('click', function() {
                row.remove();
            });

            container.appendChild(row);
        });
    </script>
</body>
</html>