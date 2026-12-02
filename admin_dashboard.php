<?php
session_start();
include 'koneksi.php';

// Proteksi halaman admin
if (!isset($_SESSION['pegawai_valid']) || $_SESSION['pegawai_valid']['divisi'] !== 'admin') {
    header("Location: login_pegawai.php");
    exit();
}

// Menu aktif
$page = $_GET['page'] ?? 'laporan';
$sub_report = $_GET['sub'] ?? 'transaksi';

// Filter tanggal
$tgl_awal  = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';


// Keyword pencarian
$keyword = isset($_GET['keyword'])
    ? trim(mysqli_real_escape_string($koneksi,$_GET['keyword']))
    : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Salon - Admin Dashboard</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#fbfbfb;
    color:#333;
}

/* ================= NAVBAR ================= */

.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:25px 60px;
    background:#fff;
    box-shadow:0 2px 15px rgba(0,0,0,.02);
}

.logo{
    font-family:"Times New Roman",serif;
    font-size:32px;
    font-weight:bold;
    color:#8c6239;
    text-decoration:none;
}

.nav-links{
    list-style:none;
    display:flex;
    gap:35px;
}

.nav-links a{
    text-decoration:none;
    color:#555;
    font-size:16px;
}

.nav-links a:hover,
.nav-links a.active{
    color:#8c6239;
    font-weight:bold;
}

/* ================= CONTENT ================= */

.content-container{
    padding:40px 60px;
}

.time-range{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
    margin-bottom:25px;
    color:#666;
}

.input-date{
    padding:8px 12px;
    border:1px solid #ccc;
    border-radius:6px;
}

.btn-filter{
    background:#8c6239;
    color:white;
    border:none;
    padding:8px 16px;
    border-radius:6px;
    cursor:pointer;
}

/* ================= LAYOUT ================= */

.report-layout{
    display:flex;
    gap:40px;
}

.sidebar-buttons{
    width:260px;
    flex-shrink:0;
    display:flex;
    flex-direction:column;
    gap:15px;
}

.btn-report{
    width:100%;
    background:#c4a482;
    color:white;
    padding:18px 22px;
    text-decoration:none;
    border-radius:8px;
    transition:.2s;
}

.btn-report:hover,
.btn-report.active{
    background:#8c6239;
}

.report-display{
    flex:1;
    background:white;
    border-radius:12px;
    padding:30px;
    box-shadow:0 4px 20px rgba(0,0,0,.03);
}

/* ================= TABLE ================= */

.table-data{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

.table-data th{
    background:#eaddca;
    color:#5c3a21;
    padding:14px;
    text-align:left;
}

.table-data td{
    padding:14px;
    border-bottom:1px solid #eee;
}

.table-data tr:hover{
    background:#fafafa;
}

/* ================= BADGE ================= */

.badge{
    padding:4px 10px;
    border-radius:12px;
    font-size:12px;
    font-weight:bold;
}

.badge-admin{
    background:#ede7f6;
    color:#5e35b1;
}

.badge-kasir{
    background:#e1f5fe;
    color:#0288d1;
}

.badge-gudang{
    background:#efebe9;
    color:#5d4037;
}

</style>

</head>
<body>

<nav class="navbar">

<a href="admin_dashboard.php" class="logo">
Salon
</a>

<ul class="nav-links">

<li>
<a href="admin_dashboard.php?page=laporan"
class="<?=($page=='laporan')?'active':'';?>">
Laporan
</a>
</li>

<li>
<a href="admin_dashboard.php?page=pelanggan"
class="<?=($page=='pelanggan')?'active':'';?>">
Data Pelanggan
</a>
</li>

<li>
<a href="admin_dashboard.php?page=pegawai"
class="<?=($page=='pegawai')?'active':'';?>">
Data Pegawai
</a>
</li>

<li>
<a href="logout.php" style="color:#d32f2f;">
Keluar
</a>
</li>

</ul>

</nav>

<div class="content-container">

<?php if($page=="laporan"): ?>

<form method="GET" action="admin_dashboard.php" class="time-range">

<input type="hidden" name="page" value="laporan">
<input type="hidden" name="sub" value="<?=htmlspecialchars($sub_report);?>">

<label>Rentang Waktu</label>

<input
type="date"
name="tgl_awal"
class="input-date"
value="<?=htmlspecialchars($tgl_awal);?>">

<label>sampai</label>

<input
type="date"
name="tgl_akhir"
class="input-date"
value="<?=htmlspecialchars($tgl_akhir);?>">

<button class="btn-filter">
Filter
</button>

<a
href="admin_dashboard.php?page=laporan&sub=<?=$sub_report;?>"
style="
background:#6c757d;
color:white;
text-decoration:none;
padding:8px 16px;
border-radius:6px;">
Reset
</a>

</form>

<div class="report-layout">

<div class="sidebar-buttons">

<a
href="admin_dashboard.php?page=laporan&sub=transaksi&tgl_awal=<?=urlencode($tgl_awal);?>&tgl_akhir=<?=urlencode($tgl_akhir);?>"
class="btn-report <?=($sub_report=='transaksi')?'active':'';?>">
Laporan Transaksi
</a>

<a
href="admin_dashboard.php?page=laporan&sub=produk&tgl_awal=<?=urlencode($tgl_awal);?>&tgl_akhir=<?=urlencode($tgl_akhir);?>"
class="btn-report <?=($sub_report=='produk')?'active':'';?>">
Laporan Produk
</a>

<a
href="admin_dashboard.php?page=laporan&sub=pegawai&tgl_awal=<?=urlencode($tgl_awal);?>&tgl_akhir=<?=urlencode($tgl_akhir);?>"
class="btn-report <?=($sub_report=='pegawai')?'active':'';?>">
Laporan Pegawai
</a>

<a
href="admin_dashboard.php?page=laporan&sub=keseluruhan&tgl_awal=<?=urlencode($tgl_awal);?>&tgl_akhir=<?=urlencode($tgl_akhir);?>"
class="btn-report <?=($sub_report=='keseluruhan')?'active':'';?>">
Laporan Keseluruhan
</a>

</div>

<div class="report-display">

<?php if($sub_report=="transaksi"): ?>

<div style="display:flex;align-items:center;gap:20px;margin-bottom:20px;">

    <h3 style="margin:0;min-width:320px;color:#5c3a21;">
        Riwayat Transaksi Pelanggan
    </h3>

    <form method="GET" action="admin_dashboard.php"
          style="display:flex;align-items:center;gap:10px;flex:1;">

        <input type="hidden" name="page" value="laporan">
        <input type="hidden" name="sub" value="transaksi">
        <input type="hidden" name="tgl_awal" value="<?= htmlspecialchars($tgl_awal); ?>">
        <input type="hidden" name="tgl_akhir" value="<?= htmlspecialchars($tgl_akhir); ?>">

        <input
            type="text"
            name="keyword"
            placeholder="Cari ID Transaksi, Pelanggan, atau Pegawai..."
            value="<?= htmlspecialchars($keyword); ?>"
            style="flex:1;padding:10px;border:1px solid #ccc;border-radius:6px;">

        <button
            style="background:#8c6239;color:white;border:none;padding:10px 20px;border-radius:6px;cursor:pointer;">
            Cari
        </button>

    </form>

    <a
        href="download_laporan.php?jenis=transaksi&tgl_awal=<?= $tgl_awal; ?>&tgl_akhir=<?= $tgl_akhir; ?>"
        style="background:#8c6239;color:white;padding:10px 18px;text-decoration:none;border-radius:6px;white-space:nowrap;">
        📄 Download PDF
    </a>

</div>

<table class="table-data">

<tr>
    <th>ID Transaksi</th>
    <th>Tanggal & Waktu</th>
    <th>Pelanggan</th>
    <th>Pegawai</th>
    <th>Metode</th>
    <th>Total Bayar</th>
</tr>

<?php

$sql = "
SELECT
    t.id_transaksi,
    t.tanggal_transaksi,
    t.metode_pembayaran,
    t.total_bayar,
    CONCAT(p.nama_pertama,' ',p.nama_belakang) AS pelanggan,
    pg.nama_pegawai
FROM transaksi t
LEFT JOIN pelanggan p
ON t.id_pelanggan = p.id
LEFT JOIN pegawai pg
ON t.id_pegawai = pg.id_pegawai
WHERE 1=1
";

if($tgl_awal != "" && $tgl_akhir != ""){
    $sql .= "
    AND t.tanggal_transaksi BETWEEN '$tgl_awal 00:00:00'
    AND '$tgl_akhir 23:59:59'
    ";
}

if($keyword != ""){
    $sql .= "
    AND (
        t.id_transaksi LIKE '%$keyword%'
        OR CONCAT(p.nama_pertama,' ',p.nama_belakang) LIKE '%$keyword%'
        OR pg.nama_pegawai LIKE '%$keyword%'
    )
    ";
}

$sql .= "
ORDER BY t.tanggal_transaksi DESC
";

$q_tx = mysqli_query($koneksi, $sql);

if(!$q_tx){
    die("SQL Error : ".mysqli_error($koneksi));
}

if(mysqli_num_rows($q_tx)==0){

}else{

    while($r=mysqli_fetch_assoc($q_tx)){

        echo "
        <tr>

            <td><strong>{$r['id_transaksi']}</strong></td>

            <td>{$r['tanggal_transaksi']}</td>

            <td>{$r['pelanggan']}</td>

            <td>{$r['nama_pegawai']}</td>

            <td>{$r['metode_pembayaran']}</td>

            <td>Rp ".number_format($r['total_bayar'],0,',','.')."</td>

        </tr>";
    }

}

?>

</table>

<?php elseif($sub_report=="produk"): ?>

<div style="display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:20px;flex-wrap:wrap;">

    <h3 style="color:#5c3a21;">
        Daftar Produk & Layanan
    </h3>

    <form method="GET"
          action="admin_dashboard.php"
          style="display:flex;align-items:center;gap:10px;flex:1;justify-content:center;">

        <input type="hidden" name="page" value="laporan">
        <input type="hidden" name="sub" value="produk">
        <input type="hidden" name="tgl_awal" value="<?= htmlspecialchars($tgl_awal); ?>">
        <input type="hidden" name="tgl_akhir" value="<?= htmlspecialchars($tgl_akhir); ?>">

        <input
            type="text"
            name="keyword"
            value="<?= htmlspecialchars($keyword); ?>"
            placeholder="Cari produk atau layanan..."
            style="width:350px;padding:10px;border:1px solid #ccc;border-radius:6px;">

        <button
            style="padding:10px 20px;background:#8c6239;color:white;border:none;border-radius:6px;cursor:pointer;">
            Cari
        </button>

    </form>

    <a
href="download_laporan.php?jenis=produk&tgl_awal=<?= urlencode($tgl_awal); ?>&tgl_akhir=<?= urlencode($tgl_akhir); ?>&keyword=<?= urlencode($keyword); ?>"
style="background:#8c6239;color:white;padding:10px 18px;text-decoration:none;border-radius:6px;white-space:nowrap;">
📄 Download PDF
</a>

</div>

<table class="table-data">

<tr>

    <th>ID</th>
    <th>Nama Item</th>
    <th>Jenis</th>
    <th>Harga</th>
    <th>Stok</th>

</tr>

<?php

$sql = "
SELECT *
FROM produk_layanan
WHERE 1=1
";

if($keyword!=""){

    $sql .= "
    AND(
        nama_item LIKE '%$keyword%'
        OR jenis LIKE '%$keyword%'
    )
    ";

}

$sql .= "
ORDER BY nama_item
";

$q=mysqli_query($koneksi,$sql);

if(!$q){
    die("SQL Error Laporan Produk : ".mysqli_error($koneksi));
}

if(mysqli_num_rows($q)==0){

    echo "
    <tr>
        <td colspan='5'
            style='text-align:center;padding:30px;color:#888;'>
            Tidak ada data ditemukan.
        </td>
    </tr>";

}else{

    while($r=mysqli_fetch_assoc($q)){

        if(isset($r['stok']) && $r['stok'] !== null && $r['stok'] !== ""){

    $stok = "<span style='font-weight:bold;color:#2e7d32;'>{$r['stok']}</span>";

}else{

    $stok = "-";

}

        echo "

        <tr>

            <td>{$r['id_produk']}</td>

            <td><strong>{$r['nama_item']}</strong></td>

            <td>{$r['jenis']}</td>

            <td>
                Rp ".number_format($r['harga'],0,',','.')."
            </td>

            <td>{$stok}</td>

        </tr>

        ";

    }

}

?>

</table>

<?php elseif($sub_report=="pegawai"): ?>

<?php

$idPegawai = isset($_GET['pegawai'])
    ? mysqli_real_escape_string($koneksi, trim($_GET['pegawai']))
    : '';

$tanggal = isset($_GET['tanggal'])
    ? mysqli_real_escape_string($koneksi, trim($_GET['tanggal']))
    : '';

?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">

    <h3 style="color:#5c3a21;">
        Laporan Aktivitas Pegawai
    </h3>

    <a
        href="download_laporan.php?jenis=pegawai&pegawai=<?=urlencode($idPegawai);?>&tanggal=<?=urlencode($tanggal);?>"
        style="background:#8c6239;color:white;padding:10px 18px;text-decoration:none;border-radius:6px;">
        📄 Download PDF
    </a>

</div>

<form method="GET"
      action="admin_dashboard.php"
      style="display:flex;gap:15px;margin-bottom:25px;align-items:center;flex-wrap:wrap;">

    <input type="hidden" name="page" value="laporan">
    <input type="hidden" name="sub" value="pegawai">
    <input type="hidden" name="tgl_awal" value="<?= htmlspecialchars($tgl_awal); ?>">
    <input type="hidden" name="tgl_akhir" value="<?= htmlspecialchars($tgl_akhir); ?>">

    <select
        name="pegawai"
        style="padding:10px;border:1px solid #ccc;border-radius:6px;min-width:220px;">

        <option value="">Semua Pegawai</option>

        <?php

        $qPegawai=mysqli_query($koneksi,"
            SELECT id_pegawai,nama_pegawai
            FROM pegawai
            WHERE divisi<>'admin'
            ORDER BY nama_pegawai
        ");

        while($pg=mysqli_fetch_assoc($qPegawai)){

            $selected=($idPegawai==$pg['id_pegawai'])?"selected":"";

            echo "<option value='{$pg['id_pegawai']}' $selected>
                    {$pg['nama_pegawai']}
                  </option>";

        }

        ?>

    </select>

    <input
        type="date"
        name="tanggal"
        value="<?= htmlspecialchars($tanggal); ?>"
        style="padding:10px;border:1px solid #ccc;border-radius:6px;">

    <button
        type="submit"
        style="padding:10px 20px;background:#8c6239;color:white;border:none;border-radius:6px;cursor:pointer;">
        Filter
    </button>

    <a
        href="admin_dashboard.php?page=laporan&sub=pegawai"
        style="background:#6c757d;color:white;padding:10px 18px;text-decoration:none;border-radius:6px;">
        Reset
    </a>

</form>

<table class="table-data">

<tr>

    <th>Tanggal</th>
    <th>Pegawai</th>
    <th>Pelanggan</th>
    <th>Layanan</th>
    <th>Total Bayar</th>

</tr>

<?php

$sql="

SELECT

DATE(t.tanggal_transaksi) AS tanggal,

pg.nama_pegawai,

CONCAT(pl.nama_pertama,' ',pl.nama_belakang) AS pelanggan,

t.total_bayar

FROM transaksi t

JOIN pegawai pg
ON t.id_pegawai=pg.id_pegawai

JOIN pelanggan pl
ON t.id_pelanggan=pl.id

WHERE 1=1

";

if($idPegawai!=""){

    $sql.=" AND pg.id_pegawai='$idPegawai' ";

}

if($tanggal!=""){

    $sql.=" AND DATE(t.tanggal_transaksi)='$tanggal' ";

}

$sql.=" ORDER BY t.tanggal_transaksi DESC ";

$q=mysqli_query($koneksi,$sql);

if(!$q){
    die("SQL Error Laporan Pegawai : ".mysqli_error($koneksi));
}

if(mysqli_num_rows($q)==0){

    echo "
    <tr>
        <td colspan='5'
            style='text-align:center;padding:30px;color:#888;'>
            Tidak ada data.
        </td>
    </tr>";

}else{

    while($r=mysqli_fetch_assoc($q)){

        echo "

        <tr>

            <td>{$r['tanggal']}</td>

            <td>{$r['nama_pegawai']}</td>

            <td>{$r['pelanggan']}</td>

            <td>-</td>

            <td>
                Rp ".number_format($r['total_bayar'],0,',','.')."
            </td>

        </tr>

        ";

    }

}

?>

</table>

<?php elseif($sub_report=="keseluruhan"): ?>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">

    <h3 style="color:#5c3a21;">
        Ringkasan Performa Salon
    </h3>

    <a
        href="download_laporan.php?jenis=keseluruhan&tgl_awal=<?= $tgl_awal; ?>&tgl_akhir=<?= $tgl_akhir; ?>"
        style="background:#8c6239;color:white;padding:10px 18px;text-decoration:none;border-radius:6px;">
        📄 Download PDF
    </a>

</div>

<?php

$where="WHERE 1=1";

if($tgl_awal!="" && $tgl_akhir!=""){

    $where.=" AND tanggal_transaksi
               BETWEEN '$tgl_awal 00:00:00'
               AND '$tgl_akhir 23:59:59'";

}

$omset=mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT SUM(total_bayar) total
FROM transaksi
$where
"));

$trx=mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) total
FROM transaksi
$where
"));

$pelanggan=mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(DISTINCT id_pelanggan) total
FROM transaksi
$where
"));

?>

<table class="table-data" style="max-width:600px;">

<tr>

    <td><strong>Total Omset</strong></td>

    <td style="text-align:right;font-weight:bold;color:#2e7d32;">

        Rp <?=number_format($omset['total']??0,0,',','.');?>

    </td>

</tr>

<tr>

    <td><strong>Total Transaksi</strong></td>

    <td style="text-align:right;">

        <?=$trx['total']??0;?> transaksi

    </td>

</tr>

<tr>

    <td><strong>Total Pelanggan Dilayani</strong></td>

    <td style="text-align:right;">

        <?=$pelanggan['total']??0;?> pelanggan

    </td>

</tr>

</table>

<?php endif; ?>

</div>

</div>

<?php elseif($page=="pelanggan"): ?>

<h3 style="margin-bottom:20px;color:#8c6239;font-size:22px;">
    Data Member / Pelanggan Terdaftar
</h3>

<table class="table-data">

<tr>
    <th>ID Member</th>
    <th>Nama Lengkap</th>
    <th>Email</th>
    <th>No Telepon</th>
    <th>Tanggal Gabung</th>
</tr>

<?php

$q=mysqli_query($koneksi,"
SELECT *
FROM pelanggan
ORDER BY id
");

while($r=mysqli_fetch_assoc($q)){

    echo "

    <tr>

        <td>
            MBR-".str_pad($r['id'],3,'0',STR_PAD_LEFT)."
        </td>

        <td>
            {$r['nama_pertama']} {$r['nama_belakang']}
        </td>

        <td>
            {$r['email']}
        </td>

        <td>
            {$r['no_telepon']}
        </td>

        <td>
            {$r['created_at']}
        </td>

    </tr>

    ";

}

?>

</table>

<?php elseif($page=="pegawai"): ?>

<div style="margin-bottom:20px;">

<a
href="pegawai_tambah.php"
style="
background:#8c6239;
color:white;
padding:10px 18px;
text-decoration:none;
border-radius:6px;">

+ Tambah Pegawai

</a>
<form method="GET" action="admin_dashboard.php" style="margin:20px 0;display:flex;gap:10px;">

    <input type="hidden" name="page" value="pegawai">

    <input
        type="text"
        name="keyword"
        value="<?= htmlspecialchars($keyword); ?>"
        placeholder="Cari nama pegawai..."
        style="padding:10px;width:300px;border:1px solid #ccc;border-radius:6px;">

    <button
        style="background:#8c6239;color:white;border:none;padding:10px 20px;border-radius:6px;">
        Cari
    </button>

</form>
</div>

<h3 style="margin-bottom:20px;color:#8c6239;">

Data Pegawai

</h3>

<table class="table-data">

<tr>

<th>ID</th>
<th>Nama</th>
<th>Username</th>
<th>Divisi</th>
<th>Jam Masuk Terakhir</th>
<th>Hadir</th>
<th>Sakit</th>
<th>Izin</th>
<th>Cuti</th>
<th>Aksi</th>

</tr>

<?php

$sql = "

SELECT

p.*,

MAX(a.jam_masuk) AS jam_masuk,

SUM(CASE WHEN a.status='Hadir' THEN 1 ELSE 0 END) AS hadir,

SUM(CASE WHEN a.status='Sakit' THEN 1 ELSE 0 END) AS sakit,

SUM(CASE WHEN a.status='Izin' THEN 1 ELSE 0 END) AS izin,

SUM(CASE WHEN a.status='Cuti' THEN 1 ELSE 0 END) AS cuti

FROM pegawai p

LEFT JOIN absen a
ON p.id_pegawai=a.id_pegawai

WHERE 1=1

";

if($keyword!=""){
    $sql .= "
    AND p.nama_pegawai LIKE '%$keyword%'
    ";
}

$sql .= "
GROUP BY p.id_pegawai
ORDER BY p.nama_pegawai
";

$q = mysqli_query($koneksi,$sql);

while($r=mysqli_fetch_assoc($q)){

$jam=$r['jam_masuk'] ?: "-";

echo "

<tr>

<td>{$r['id_pegawai']}</td>

<td>{$r['nama_pegawai']}</td>

<td>{$r['username']}</td>

<td>

<span class='badge badge-{$r['divisi']}'>

{$r['divisi']}

</span>

</td>

<td>{$jam}</td>

<td style='text-align:center;'>{$r['hadir']}</td>

<td style='text-align:center;'>{$r['sakit']}</td>

<td style='text-align:center;'>{$r['izin']}</td>

<td style='text-align:center;'>{$r['cuti']}</td>

<td>

<a
href='pegawai_edit.php?id={$r['id_pegawai']}'
style='
background:#1976d2;
color:white;
padding:6px 12px;
text-decoration:none;
border-radius:5px;'>

Edit

</a>

<a
href='pegawai_hapus.php?id={$r['id_pegawai']}'
onclick=\"return confirm('Yakin ingin menghapus pegawai ini?')\"
style='
background:#d32f2f;
color:white;
padding:6px 12px;
text-decoration:none;
border-radius:5px;
margin-left:5px;'>

Hapus

</a>

</td>

</tr>

";

}

?>

</table>

<?php endif; ?>

</div>

</body>

</html>