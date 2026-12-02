
<?php
session_start();
include 'koneksi.php';

$pesan = "";
$status_pesan = "";

// PROSES SIMPAN PRODUK
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah_produk'])) {

    // Mengambil data dari form
    $id_produk = trim($_POST['id_produk']);
    $nama_item = trim($_POST['nama_item']);
    $jenis = $_POST['jenis'];
    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    $tanggal_masuk = $_POST['tanggal_masuk'] ?? '';
    $tanggal_expired = $_POST['tanggal_expired'] ?? '';

    // Validasi data dasar
    
if (
    $id_produk == '' ||
    $nama_item == '' ||
    !in_array($jenis, ['hair', 'body']) ||
    $harga < 0 ||
    $stok < 0
) {
    $pesan = "Data produk tidak valid. Periksa kembali input Anda.";
    $status_pesan = "error";
}
 else {

        // Validasi tanggal khusus produk
        if ($jenis == 'Produk') {

            if ($tanggal_masuk == '' || $tanggal_expired == '') {

                $pesan = "Tanggal masuk dan expired wajib diisi.";
                $status_pesan = "error";

            } else {

                // Validasi format tanggal
                $format_masuk = DateTime::createFromFormat('!Y-m-d', $tanggal_masuk);
                $format_expired = DateTime::createFromFormat('!Y-m-d', $tanggal_expired);

                $valid_masuk = $format_masuk &&
                    $format_masuk->format('Y-m-d') === $tanggal_masuk;

                $valid_expired = $format_expired &&
                    $format_expired->format('Y-m-d') === $tanggal_expired;

                if (!$valid_masuk || !$valid_expired) {

                    $pesan = "Format tanggal tidak valid.";
                    $status_pesan = "error";

                } elseif ($tanggal_expired < $tanggal_masuk) {

                    $pesan = "Tanggal expired tidak boleh lebih awal dari tanggal masuk.";
                    $status_pesan = "error";

                }
            }

        } else {

            // Layanan tidak membutuhkan tanggal
            $tanggal_masuk = null;
            $tanggal_expired = null;
        }

        // Lanjutkan jika tidak ada error
        if ($status_pesan == "") {

            // Cek ID produk
            $query_cek = "SELECT id_produk FROM produk_layanan WHERE id_produk = ?";
            $stmt_cek = mysqli_prepare($koneksi, $query_cek);

            mysqli_stmt_bind_param($stmt_cek, "s", $id_produk);
            mysqli_stmt_execute($stmt_cek);

            $hasil_cek = mysqli_stmt_get_result($stmt_cek);

            if (mysqli_num_rows($hasil_cek) > 0) {

                $pesan = "Gagal! ID Produk sudah terdaftar di database.";
                $status_pesan = "error";

            } else {

                // Simpan produk beserta tanggal
                $query_insert = "INSERT INTO produk_layanan
                    (id_produk, nama_item, jenis, harga, stok,
                     tanggal_masuk, tanggal_expired)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($koneksi, $query_insert);

                mysqli_stmt_bind_param(
                    $stmt,
                    "sssiiss",
                    $id_produk,
                    $nama_item,
                    $jenis,
                    $harga,
                    $stok,
                    $tanggal_masuk,
                    $tanggal_expired
                );

                if (mysqli_stmt_execute($stmt)) {

                    $pesan = "Berhasil! Produk " .
                        htmlspecialchars($nama_item) .
                        " berhasil disimpan ke database.";

                    $status_pesan = "sukses";

                } else {

                    $pesan = "Gagal menyimpan data: " .
                        mysqli_stmt_error($stmt);

                    $status_pesan = "error";
                }

                mysqli_stmt_close($stmt);
            }

            mysqli_stmt_close($stmt_cek);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Salon - Tambah Produk</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background-color: #fdfcfb;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 60px;
            background-color: #fff;
            box-shadow: 0 2px 15px rgba(0,0,0,0.02);
        }

        .brand-title {
            font-family: 'Times New Roman', serif;
            font-size: 32px;
            font-weight: bold;
            color: #8c6239;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 35px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 16px;
            color: #555;
            font-weight: 500;
        }

        .nav-links a.active {
            color: #e01bb2;
            font-weight: bold;
            text-decoration: underline;
        }

        /* FORM CONTAINER */
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .form-card {
            background-color: #a68c73;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            color: #fff;
        }

        .form-card h2 {
            font-size: 24px;
            margin-bottom: 25px;
            border-bottom: 2px solid #c2b09e;
            padding-bottom: 10px;
        }

        /* INPUT */
        .input-group {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }

        .input-group label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 12px 15px;
            border-radius: 8px;
            border: none;
            outline: none;
            font-size: 14px;
            color: #333;
            background-color: #fff;
        }

        .input-group input::placeholder {
            color: #aaa;
        }

        .input-group input:disabled {
            background-color: #e8e1da;
            cursor: not-allowed;
        }

        /* NOTIFIKASI */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-sukses {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* BUTTON */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: #000;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
            margin-top: 10px;
            transition: 0.2s;
        }

        .btn-submit:hover {
            background-color: #222;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .navbar {
                padding: 20px;
                flex-direction: column;
                gap: 20px;
            }

            .nav-links {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .form-card {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">

    <a href="gudang_dashboard.php" class="brand-title">
        Salon
    </a>

    <div class="nav-links">
        <a href="gudang_dashboard.php">Home</a>

        <a href="gudang_cari.php">Cari Produk</a>

        <a href="gudang_tambah.php" class="active">
            Tambah Produk
        </a>

        <a href="logout.php">Keluar</a>
    </div>

</nav>

<!-- FORM TAMBAH PRODUK -->
<div class="form-container">

    <div class="form-card">

        <h2>Input Data Produk Baru</h2>

        <?php if (!empty($pesan)): ?>

            <div class="alert alert-<?php echo $status_pesan; ?>">
                <?php echo $pesan; ?>
            </div>

        <?php endif; ?>

        <form action="" method="POST">

            <div class="input-group">
                <label for="id_produk">ID Produk / Barcode</label>

                <input
                    type="text"
                    id="id_produk"
                    name="id_produk"
                    placeholder="Contoh: N01AA"
                    required
                >
            </div>

            <div class="input-group">
                <label for="nama_item">Nama Produk / Barang</label>

                <input
                    type="text"
                    id="nama_item"
                    name="nama_item"
                    placeholder="Contoh: Serum Rambut Keratin"
                    required
                >
            </div>

            
<div class="input-group">
    <label for="jenis">Kategori Produk</label>

    <select id="jenis" name="jenis" required>
        <option value="">-- Pilih Kategori --</option>
        <option value="hair">Hair</option>
        <option value="body">Body</option>
    </select>
</div>


            <div class="input-group">
                <label for="harga">Harga (Rp)</label>

                <input
                    type="number"
                    id="harga"
                    name="harga"
                    placeholder="Contoh: 85000"
                    min="0"
                    required
                >
            </div>

            <div class="input-group">
                <label for="stok">Jumlah Stok Awal</label>

                <input
                    type="number"
                    id="stok"
                    name="stok"
                    placeholder="Contoh: 25"
                    min="0"
                    required
                >
            </div>

            <!-- TANGGAL MASUK -->
            <div class="input-group">
                <label for="tanggal_masuk">Tanggal Masuk</label>

                <input
                    type="date"
                    id="tanggal_masuk"
                    name="tanggal_masuk"
                >
            </div>

            <!-- TANGGAL EXPIRED -->
            <div class="input-group">
                <label for="tanggal_expired">Tanggal Expired</label>

                <input
                    type="date"
                    id="tanggal_expired"
                    name="tanggal_expired"
                >
            </div>

            <button
                type="submit"
                name="tambah_produk"
                class="btn-submit"
            >
                SIMPAN KE DATABASE
            </button>

        </form>

    </div>

</div>

<!-- PENGATURAN INPUT TANGGAL -->

<script>
    const tanggalMasuk =
        document.getElementById('tanggal_masuk');

    const tanggalExpired =
        document.getElementById('tanggal_expired');

    // Aktifkan kedua input tanggal
    tanggalMasuk.disabled = false;
    tanggalExpired.disabled = false;

    // Wajib diisi
    tanggalMasuk.required = true;
    tanggalExpired.required = true;
</script>

</body>
</html>