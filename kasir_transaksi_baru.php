<?php
include 'koneksi.php';

// Ambil data pegawai/kasir untuk dropdown
$result_kasir = mysqli_query($koneksi, "SELECT id_pegawai, nama_pegawai FROM pegawai WHERE divisi = 'kasir'");

// Ambil data produk retail (Menghilangkan AND stok > 0 agar semua produk muncul)
$result_produk = mysqli_query($koneksi,"
SELECT *
FROM produk_layanan
WHERE stok > 0
ORDER BY nama_item ASC
");

$result_hair = mysqli_query($koneksi,"
SELECT *
FROM produk_layanan
WHERE jenis='Hair Treatment'
ORDER BY nama_item ASC
");

$result_body = mysqli_query($koneksi,"
SELECT *
FROM produk_layanan
WHERE jenis='Body Treatment'
ORDER BY nama_item ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir - Buat Transaksi Baru</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fdfcfb; margin: 0; }
        .form-transaksi-container { max-width: 850px; margin: 40px auto; padding: 0 20px; }
        
        .kasir-dark-box { background-color: #4a3b2c; border-radius: 6px; padding: 40px; color: #ffffff; box-sizing: border-box; }
        .box-main-title { text-align: center; font-size: 22px; font-weight: bold; margin-bottom: 35px; }
        
        /* Desain Baris Input Teks & Dropdown */
        .input-row-group { margin-bottom: 15px; }
        .input-row-group input, .input-row-group select { 
            width: 100%; 
            padding: 14px; 
            background-color: #bfa38a; 
            border: none; 
            border-radius: 6px; 
            font-size: 14px; 
            color: #ffffff; 
            box-sizing: border-box; 
            outline: none; 
            appearance: none; /* Menghilangkan panah default browser */
            -webkit-appearance: none;
        }
        .input-row-group select option {
            background-color: #4a3b2c;
            color: #ffffff;
        }
        .input-row-group input::placeholder { color: #f5eae1; }
        
        /* Sub Header Treatment Kategori */
        .treatment-header-box { width: 100%; padding: 10px 15px; background-color: #bfa38a; border-radius: 6px; font-size: 14px; font-weight: bold; box-sizing: border-box; margin-bottom: 10px; }
        
        /* Grid Pilihan Checkbox */
        .treatment-grid-selection { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; }
        .checkbox-item-card { display: flex; align-items: center; background-color: #bfa38a; padding: 12px; border-radius: 6px; }
        .checkbox-item-card input { margin-right: 12px; transform: scale(1.2); }
        
        /* Bar Tambah Produk Bawah */
        .product-add-bar { display: flex; justify-content: space-between; align-items: center; width: 100%; padding: 14px; background-color: #bfa38a; border-radius: 6px; box-sizing: border-box; margin-bottom: 15px; color: #f5eae1; font-size: 14px; }
        .product-select-dropdown {
            background-color: #4a3b2c;
            color: #ffffff;
            border: 1px solid #bfa38a;
            padding: 6px 12px;
            border-radius: 4px;
            outline: none;
            max-width: 50%;
        }
        .btn-add-prod {
            background-color: #4a3b2c; color: white; border: 1px solid #bfa38a; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-weight: bold;
        }
        .btn-add-prod:hover { background-color: #362b20; }

        /* Dua Tombol Pembayaran Sejajar */
        .payment-actions-flex { display: flex; gap: 40px; margin-top: 30px; }
        .btn-pay-method { flex: 1; padding: 14px; font-size: 15px; font-weight: bold; color: #ffffff; background-color: #000000; border: none; border-radius: 6px; cursor: pointer; text-align: center; text-decoration: none; }
        .btn-pay-method:hover { background-color: #222222; }
        
        .nav-links a.active-kasir { color: #ff00cc !important; border-bottom: 2px solid #ff00cc; }

        /* List Produk Terpilih */
        #daftar_produk_terpilih { list-style: none; padding: 0; margin: 0 0 35px 0; }
        .prod-item-list { display: flex; justify-content: space-between; align-items: center; background-color: #bfa38a; padding: 10px 15px; margin-bottom: 5px; border-radius: 6px; font-size: 13px; color: #ffffff; }
        .btn-del-prod { background: #ff4d4d; color: white; border: none; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-del-prod:hover { background: #cc0000; }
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
            <div class="box-main-title">Buat Transaksi Baru</div>
            
           <form id="formTransaksi" action="menunggu_pembayaran.php" method="POST">
                <input type="hidden" name="method" id="payment_method" value="cash">

                <div class="input-row-group">
                    <input type="text" id="input_nama_pelanggan" name="nama_pelanggan" placeholder="Nama Pelanggan" required>
                </div>
                
                <div class="treatment-header-box">Hair Treatment</div>
                <div class="treatment-grid-selection">
                    <div class="checkbox-item-card"><input type="checkbox" name="layanan[]" value="1" id="c1"><label for="c1">Cutting</label></div>
                    <div class="checkbox-item-card"><input type="checkbox" name="layanan[]" value="2" id="c2"><label for="c2">Smoothing</label></div>
                    <div class="checkbox-item-card"><input type="checkbox" name="layanan[]" value="3" id="c3"><label for="c3">Coloring</label></div>
                    <div class="checkbox-item-card"><input type="checkbox" name="layanan[]" value="4" id="c4"><label for="c4">Creambath</label></div>
                </div>
                
                <div class="treatment-header-box">Body Treatment</div>
                <div class="treatment-grid-selection">
                    <div class="checkbox-item-card"><input type="checkbox" name="layanan[]" value="5" id="b1"><label for="b1">Hot Stone Massage</label></div>
                    <div class="checkbox-item-card"><input type="checkbox" name="layanan[]" value="6" id="b2"><label for="b2">Hand Massage</label></div>
                    <div class="checkbox-item-card"><input type="checkbox" name="layanan[]" value="7" id="b3"><label for="b3">Back Message</label></div>
                    <div class="checkbox-item-card"><input type="checkbox" name="layanan[]" value="8" id="b4"><label for="b4">Leg Message</label></div>
                </div>
                
                <div class="input-row-group">
                    <select id="select_penanggung_jawab" name="penanggung_jawab" required>
                        <option value="" disabled selected style="color: #f5eae1;">Pilih Penanggung Jawab (Kasir)</option>
                        <?php 
                        if ($result_kasir && mysqli_num_rows($result_kasir) > 0) {
                            while ($kasir = mysqli_fetch_assoc($result_kasir)) {
                                echo "<option value='".htmlspecialchars($kasir['nama_pegawai'])."'>".htmlspecialchars($kasir['nama_pegawai'])."</option>";
                            }
                        } else {
                            echo "<option value='' disabled>-- Tidak ada data kasir di database --</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="input-row-group">
                    <input type="date" name="tanggal" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <div class="product-add-bar">
                    <span>Produk yang digunakan:</span>
                    <div style="display: flex; gap: 10px; align-items: center; width: 65%; justify-content: flex-end;">
                        <select id="pilihan_produk" class="product-select-dropdown">
                            <option value="">-- Pilih Produk --</option>
                            <?php while($produk=mysqli_fetch_assoc($result_produk)){ ?>
                                <option value="<?php echo $produk['id_produk']; ?>" data-nama="<?php echo $produk['nama_item']; ?>" data-harga="<?php echo $produk['harga']; ?>">
                                    <?php echo $produk['nama_item']; ?>
                                </option>
                            <?php } ?>
                        </select>
                        <button type="button" class="btn-add-prod" onclick="tambahProdukKeList()">+ Tambah</button>
                    </div>
                </div>
                
                <ul id="daftar_produk_terpilih"></ul>
                
                <div class="payment-actions-flex">
                    <button type="button" class="btn-pay-method" onclick="jalankanSubmit('cash')">Cash</button>
                    <button type="button" class="btn-pay-method" onclick="jalankanSubmit('mobile')">Transfer</button>
                </div>
            </form>
        </div>
    </div>

<script>
function tambahProdukKeList() {
    const select = document.getElementById('pilihan_produk');
    const idProduk = select.value;
    
    if (!idProduk) {
        alert('Silakan pilih produk retail terlebih dahulu!');
        return;
    }

    const optionTerpilih = select.options[select.selectedIndex];
    const namaProduk = optionTerpilih.getAttribute('data-nama');
    const hargaProduk = optionTerpilih.getAttribute('data-harga');

    if (document.getElementById('item_prod_' + idProduk)) {
        alert('Produk ini sudah ditambahkan ke daftar!');
        return;
    }

    const daftar = document.getElementById('daftar_produk_terpilih');
    const li = document.createElement('li');
    li.id = 'item_prod_' + idProduk;
    li.className = 'prod-item-list';
    li.innerHTML = `
        <span><strong>${namaProduk}</strong> - Rp ${parseInt(hargaProduk).toLocaleString('id-ID')}</span>
        <input type="hidden" name="produk_terpilih[]" value="${idProduk}">
        <button type="button" class="btn-del-prod" onclick="hapusProdukDariList('${idProduk}')">Hapus</button>
    `;

    daftar.appendChild(li);
    select.value = '';
}

function hapusProdukDariList(idProduk) {
    const item = document.getElementById('item_prod_' + idProduk);
    if (item) item.remove();
}

function jalankanSubmit(metode) {
    const namaPelanggan = document.getElementById('input_nama_pelanggan').value.trim();
    const penanggungJawab = document.getElementById('select_penanggung_jawab').value;

    if (namaPelanggan === "") {
        alert("Nama Pelanggan harus diisi terlebih dahulu!");
        document.getElementById('input_nama_pelanggan').focus();
        return;
    }

    if (penanggungJawab === "") {
        alert("Silakan pilih Penanggung Jawab (Kasir) terlebih dahulu!");
        document.getElementById('select_penanggung_jawab').focus();
        return;
    }

    document.getElementById('payment_method').value = metode;
    document.getElementById('formTransaksi').submit();
}
</script>
</body>
</html>