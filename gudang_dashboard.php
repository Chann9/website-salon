<?php
session_start();
include 'koneksi.php';

/* ==========================
   PROTEKSI HALAMAN
========================== */

// if(!isset($_SESSION['pegawai'])){
//     header("Location: login_pegawai.php");
//     exit();
//}

/* ==========================
   AMBIL FILTER
========================== */

$search = isset($_GET['search'])
    ? mysqli_real_escape_string($koneksi, trim($_GET['search']))
    : "";

$kategori = isset($_GET['kategori'])
    ? mysqli_real_escape_string($koneksi, $_GET['kategori'])
    : "";

$status = isset($_GET['status'])
    ? $_GET['status']
    : "";

/* ==========================
   QUERY DASAR
========================== */

$sql = "SELECT * FROM produk_layanan";

if($search!=""){
    $sql .= " AND (
        id_produk LIKE '%$search%'
        OR nama_item LIKE '%$search%'
    )";
}

if($kategori!=""){
    $sql .= " AND kategori='$kategori'";
}

if($status=="aman"){
    $sql .= " AND stok > 25";
}
elseif($status=="segera"){
    $sql .= " AND stok BETWEEN 11 AND 25";
}
elseif($status=="menipis"){
    $sql .= " AND stok BETWEEN 1 AND 10";
}
elseif($status=="habis"){
    $sql .= " AND stok <=0";
}

$sql .= " ORDER BY id_produk ASC";

$query_stok = mysqli_query($koneksi,$sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Dashboard Gudang</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#fdfcfb;
}

/* ================= NAVBAR ================= */

.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:25px 60px;
    background:#fff;
    box-shadow:0 2px 15px rgba(0,0,0,.05);
}

.brand-title{
    font-family:"Times New Roman";
    font-size:32px;
    color:#8c6239;
    font-weight:bold;
    text-decoration:none;
}

.nav-links{
    display:flex;
    gap:35px;
}

.nav-links a{
    text-decoration:none;
    color:#555;
    font-weight:500;
}

.nav-links a.active{
    color:#d81b9c;
    font-weight:bold;
}

/* ================= CONTAINER ================= */

.gudang-container{

    max-width:1200px;

    margin:45px auto 0;

    padding:0 20px;

}

.gudang-card{

    background:#a68c73;

    border-radius:12px;

    padding:30px;

}

/* ================= HEADER ================= */

.header-section{

    display:flex;

    justify-content:space-between;

    align-items:flex-start;

    gap:30px;

    margin-bottom:25px;

}

.header-kiri{

    color:white;

}

.header-kiri h2{

    font-size:28px;

    margin-bottom:15px;

}

.filter-form{

    display:flex;

    gap:12px;

    flex-wrap:wrap;

}

.filter-form input,

.filter-form select{

    padding:10px 15px;

    border:none;

    border-radius:8px;

    outline:none;

    min-width:150px;

}

.filter-form button{

    padding:10px 20px;

    background:#222;

    color:white;

    border:none;

    border-radius:8px;

    cursor:pointer;

}

.filter-form button:hover{

    background:#000;

}
/* ================= TABLE ================= */

.table-gudang{

    width:100%;

    border-collapse:collapse;

    background:#fff;

    border-radius:10px;

    overflow:hidden;

}

.table-gudang th{

    background:#c2b09e;

    color:#fff;

    padding:15px;

    text-align:left;

    font-size:14px;

}

.table-gudang td{

    padding:15px;

    border-bottom:1px solid #eee;

    color:#333;

    font-size:14px;

}

.status-aman{
    color:#2e7d32;
    font-weight:bold;
}

.status-segera{
    color:#1565c0;
    font-weight:bold;
}

.status-menipis{
    color:#ef6c00;
    font-weight:bold;
}

.status-expired{
    color:#c62828;
    font-weight:bold;
}

/* ================= BUTTON ================= */

.footer-action{

    display:flex;

    justify-content:flex-end;

    margin-top:25px;

}

.btn-edit-laporan{

    background:#000;

    color:#fff;

    text-decoration:none;

    padding:12px 30px;

    border-radius:6px;

    font-weight:bold;

}

.btn-edit-laporan:hover{

    background:#222;

}

</style>

</head>

<body>

<nav class="navbar">

<a href="gudang_dashboard.php" class="brand-title">

Salon

</a>

<div class="nav-links">

<a href="gudang_dashboard.php" class="active">

Home

</a>

<a href="gudang_cari.php">

Cari Produk

</a>

<a href="gudang_tambah.php">

Tambah Produk

</a>

<a href="logout.php">

Keluar

</a>

</div>

</nav>

<div class="gudang-container">

<div class="gudang-card">

<div class="header-section">

<div class="header-kiri">

<h2>

Stok Saat Ini

</h2>

<form method="GET" class="filter-form">

<input
type="text"
name="search"
placeholder="Cari Produk..."
value="<?php echo htmlspecialchars($search); ?>">

<select name="kategori">

<option value="">Semua Kategori</option>

<option value="hair"
<?php if($kategori=="hair") echo "selected"; ?>>

Hair

</option>

<option value="body"
<?php if($kategori=="body") echo "selected"; ?>>

Body

</option>

</select>

<select name="status">

<option value="">Semua Status</option>

<option value="aman"
<?php if($status=="aman") echo "selected"; ?>>

Aman

</option>

<option value="segera"
<?php if($status=="segera") echo "selected"; ?>>

Segera Digunakan

</option>

<option value="menipis"
<?php if($status=="menipis") echo "selected"; ?>>

Menipis

</option>

<option value="habis"
<?php if($status=="habis") echo "selected"; ?>>

Habis

</option>

</select>

<button type="submit">

Filter

</button>

</form>

</div>

</div>

<table class="table-gudang">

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

<?php

if(mysqli_num_rows($query_stok)==0){

?>

<tr>

<td colspan="7" style="text-align:center;padding:30px;color:#777;">

Data tidak ditemukan

</td>

</tr>

<?php

}else{

while($row=mysqli_fetch_assoc($query_stok)){

$stok=(int)$row['stok'];

if($stok<=0){

$status_class="status-expired";
$status_text="Habis";

}elseif($stok<=10){

$status_class="status-menipis";
$status_text="Menipis";

}elseif($stok<=25){

$status_class="status-segera";
$status_text="Segera Digunakan";

}else{

$status_class="status-aman";
$status_text="Aman";

}

$tgl_masuk = "-";

if(!empty($row['tanggal_masuk'])){
    $tgl_masuk = date(
        "d-m-Y",
        strtotime($row['tanggal_masuk'])
    );
}

$tgl_expired = "-";

if(!empty($row['tanggal_expired'])){
    $tgl_expired = date(
        "d-m-Y",
        strtotime($row['tanggal_expired'])
    );
}

?>

<tr>

<td>

<?php echo htmlspecialchars($row['id_produk']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['nama_item']); ?>

</td>

<td>

<?php
echo !empty($row['kategori'])
    ? htmlspecialchars(ucfirst($row['kategori']))
    : htmlspecialchars(ucfirst($row['jenis']));
?>

</td>

<td>

<?php echo $tgl_masuk; ?>

</td>

<td>

<?php echo $tgl_expired; ?>

</td>

<td>

<?php echo $stok; ?>

</td>

<td class="<?php echo $status_class; ?>">

<?php echo $status_text; ?>

</td>

</tr>

<?php

}

}

?>

</tbody>

</table>

</div>

<div class="footer-action">

<a
href="gudang_edit.php"
class="btn-edit-laporan">

Edit Laporan Produk

</a>

</div>

</div>

</body>

</html>