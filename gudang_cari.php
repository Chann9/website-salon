
<?php
session_start();
include 'koneksi.php';

// =====================================
// INISIALISASI PENCARIAN
// =====================================

$keyword = "";
$hasil_cari = [];
$pesan_error = "";
$sudah_mencari = false;

// =====================================
// PROSES PENCARIAN PRODUK
// =====================================

if (isset($_GET['keyword'])) {

    $keyword = trim($_GET['keyword']);
    $sudah_mencari = true;qq

    if ($keyword !== "") {

        $cari = mysqli_real_escape_string($koneksi, $keyword);

        $query_cari = "
            SELECT *
            FROM produk_layanan
            WHERE
                CAST(id_produk AS CHAR) LIKE '%$cari%'
                OR nama_item LIKE '%$cari%'
            ORDER BY id_produk ASC
        ";

        $result = mysqli_query($koneksi, $query_cari);

        if (!$result) {
            die("Pencarian gagal: " . mysqli_error($koneksi));
        }

        while ($row = mysqli_fetch_assoc($result)) {
            $hasil_cari[] = $row;
        }
    }

}

// =====================================
// FUNGSI STATUS STOK
// =====================================

function statusStok($stok) {

    $stok = (int) $stok;

    if ($stok <= 0) {

        return [
            'text' => 'Habis',
            'class' => 'status-habis'
        ];

    } elseif ($stok <= 10) {

        return [
            'text' => 'Menipis',
            'class' => 'status-menipis'
        ];

    } elseif ($stok <= 25) {

        return [
            'text' => 'Segera Digunakan',
            'class' => 'status-segera'
        ];

    } else {

        return [
            'text' => 'Aman',
            'class' => 'status-aman'
        ];
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Salon - Cari Produk</title>

    <style>

        /* RESET */

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        body {
            background-color: #f6f6f6;
            padding: 40px;
            color: #333;
        }

        /* CONTAINER */

        .page-container {
            background-color: #ffffff;
            width: 1200px;
            max-width: 100%;
            margin: 0 auto;
            min-height: 800px;
            border-radius: 8px;
            box-shadow: 0 4px 30px rgba(0,0,0,0.03);
            padding: 40px 60px;
            position: relative;
        }

        /* HEADER */

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 50px;
        }

        .logo-box {
            display: flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }

        .logo-s {
            font-family: 'Cursive', 'Zapfino', serif;
            font-size: 50px;
            color: #111;
            font-weight: normal;
            line-height: 1;
        }

        .logo-text {
            font-size: 24px;
            color: #111;
            font-weight: 300;
            margin-top: 15px;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 14px;
            color: #555;
            font-weight: 500;
            transition: 0.2s;
        }

        .nav-links a.active {
            color: #e01bb2;
            position: relative;
        }

        .nav-links a.active::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: #e01bb2;
        }

        /* SEARCH */

        .search-form {
            width: 100%;
            margin-bottom: 60px;
        }

        .search-input-wrapper {
            width: 100%;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 16px 20px 16px 60px;
            background-color: #a88e76;
            border: none;
            border-radius: 30px;
            color: #fff;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
        }

        .search-input::placeholder {
            color: rgba(255,255,255,0.7);
            font-weight: 300;
        }

        .search-input:focus {
            background-color: #967d66;
            box-shadow: 0 4px 15px rgba(168,142,118,0.3);
        }

        .search-icon {
            position: absolute;
            top: 50%;
            left: 22px;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.8);
            font-size: 20px;
        }

        /* HASIL PENCARIAN */

        .results-section {
            width: 100%;
        }

        .table-mockup {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .table-mockup th {
            text-align: left;
            padding: 15px 10px;
            color: #111;
            font-weight: bold;
            white-space: nowrap;
        }

        .table-mockup td {
            padding: 20px 10px;
            color: #333;
            vertical-align: top;
            white-space: nowrap;
        }

        .table-mockup th:first-child,
        .table-mockup td:first-child {
            padding-left: 0;
        }

        .table-mockup th:last-child,
        .table-mockup td:last-child {
            padding-right: 0;
        }

        /* TEXT */

        .text-xxxxx {
            color: #555;
        }

        .text-date {
            color: #555;
        }

        /* NOTIFIKASI */

        .notif-box {
            text-align: center;
            padding: 50px 0;
            color: #8c6239;
            font-size: 15px;
        }

        .notif-error {
            color: #c62828;
            font-weight: bold;
        }

        /* STATUS */

        .status-aman {
            color: #2e7d32 !important;
            font-weight: bold;
        }

        .status-segera {
            color: #1565c0 !important;
            font-weight: bold;
        }

        .status-menipis {
            color: #ef6c00 !important;
            font-weight: bold;
        }

        .status-habis {
            color: #c62828 !important;
            font-weight: bold;
        }

        /* RESPONSIVE */

        @media(max-width: 768px) {

            body {
                padding: 15px;
            }

            .page-container {
                padding: 25px 20px;
            }

            .header-row {
                flex-direction: column;
                gap: 25px;
                align-items: flex-start;
            }

            .nav-links {
                gap: 18px;
                flex-wrap: wrap;
            }

            .table-mockup {
                min-width: 700px;
            }

            .results-section {
                overflow-x: auto;
            }
        }

    </style>

</head>

<body>

<div class="page-container">

    <!-- HEADER -->

    <header class="header-row">

        <a href="gudang_dashboard.php" class="logo-box">

            <span class="logo-s">S</span>
            <span class="logo-text">alon</span>

        </a>

        <ul class="nav-links">

            <li>
                <a href="gudang_dashboard.php">
                    Home
                </a>
            </li>

            <li>
                <a href="gudang_cari.php" class="active">
                    Cari Produk
                </a>
            </li>

            <li>
                <a href="gudang_tambah.php">
                    Tambah Produk
                </a>
            </li>

            <li>
                <a href="logout.php">
                    Keluar
                </a>
            </li>

        </ul>

    </header>

    <!-- FORM PENCARIAN -->

    <form action="gudang_cari.php" method="GET" class="search-form">

        <div class="search-input-wrapper">

            <span class="search-icon">🔍</span>

            <input
                type="text"
                name="keyword"
                class="search-input"
                placeholder="ID Produk atau nama produk"
                value="<?php echo htmlspecialchars($keyword); ?>"
                required
            >

        </div>

    </form>

    <!-- HASIL PENCARIAN -->

    <div class="results-section">

        <?php if (!$sudah_mencari): ?>

            <div class="notif-box">

                Silakan masukkan kata kunci pada kotak pencarian di atas...

            </div>

        <?php elseif ($keyword === ""): ?>

            <div class="notif-box notif-error">

                Masukkan ID atau nama produk terlebih dahulu.

            </div>

        <?php elseif (count($hasil_cari) == 0): ?>

            <div class="notif-box notif-error">

                Barang dengan kata kunci
                "<?php echo htmlspecialchars($keyword); ?>"
                tidak tersedia di gudang.

            </div>

        <?php else: ?>

            <table class="table-mockup">

                <thead>

                    <tr>

                        <th>ID Produk</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Tanggal Masuk</th>
                        <th>Expired</th>
                        <th>Stok</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($hasil_cari as $row): ?>

                        <?php

                        $stok = (int) $row['stok'];

                        $status = statusStok($stok);

                        // Tanggal masuk
                        $tanggal_masuk = "-";

                        if (
                            isset($row['tanggal_masuk']) &&
                            !empty($row['tanggal_masuk']) &&
                            $row['tanggal_masuk'] != '0000-00-00'
                        ) {

                            $tanggal_masuk = date(
                                'd-m-Y',
                                strtotime($row['tanggal_masuk'])
                            );
                        }

                        // Tanggal expired
                        $tanggal_expired = "-";

                        if (
                            isset($row['tanggal_expired']) &&
                            !empty($row['tanggal_expired']) &&
                            $row['tanggal_expired'] != '0000-00-00'
                        ) {

                            $tanggal_expired = date(
                                'd-m-Y',
                                strtotime($row['tanggal_expired'])
                            );
                        }

                        ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($row['id_produk']); ?>
                            </td>

                            <td class="text-xxxxx">
                                <?php echo htmlspecialchars($row['nama_item']); ?>
                            </td>

                            <td class="text-xxxxx">
                                <?php echo htmlspecialchars(ucfirst($row['jenis'])); ?>
                            </td>

                            <td class="text-date">
                                <?php echo $tanggal_masuk; ?>
                            </td>

                            <td class="text-date">
                                <?php echo $tanggal_expired; ?>
                            </td>

                            <td>
                                <?php echo number_format($stok, 0, ',', '.'); ?>
                            </td>

                            <td class="<?php echo $status['class']; ?>">
                                <?php echo $status['text']; ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php endif; ?>

    </div>

</div>

</body>
</html>