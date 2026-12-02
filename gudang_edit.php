<?php
include 'koneksi.php';

/* ==========================
   PROSES SIMPAN PERUBAHAN
========================== */

if(isset($_POST['simpan'])){

    $jumlah = count($_POST['id_lama']);

    for($i=0; $i<$jumlah; $i++){

        $id_lama = mysqli_real_escape_string(
            $koneksi,
            $_POST['id_lama'][$i]
        );

        $id_produk = mysqli_real_escape_string(
            $koneksi,
            trim($_POST['id_produk'][$i])
        );

        $nama_item = mysqli_real_escape_string(
            $koneksi,
            trim($_POST['nama_item'][$i])
        );

        $jenis = mysqli_real_escape_string(
            $koneksi,
            trim($_POST['jenis'][$i])
        );

        $harga = (int)$_POST['harga'][$i];

        $stok = (int)$_POST['stok'][$i];

        mysqli_query(

            $koneksi,

            "UPDATE produk_layanan SET

                id_produk='$id_produk',
                nama_item='$nama_item',
                jenis='$jenis',
                harga='$harga',
                stok='$stok'

            WHERE id_produk='$id_lama'"

        );

    }

    echo "

    <script>

    alert('Data berhasil diperbarui');

    window.location='gudang_dashboard.php';

    </script>

    ";

    exit;

}


/* ==========================
   SEARCH
========================== */

$search = "";

if(isset($_GET['search'])){

    $search = mysqli_real_escape_string(
        $koneksi,
        trim($_GET['search'])
    );

}

if($search==""){

    $query = mysqli_query(

        $koneksi,

        "SELECT *
        FROM produk_layanan
        ORDER BY id_produk ASC"

    );

}else{

    $query = mysqli_query(

        $koneksi,

        "SELECT *
        FROM produk_layanan

        WHERE

        id_produk LIKE '%$search%'

        OR

        nama_item LIKE '%$search%'

        ORDER BY id_produk ASC"

    );

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>

Gudang - Edit Laporan

</title>

<link rel="stylesheet"
href="css/style.css">

<style>

*{

box-sizing:border-box;

}

body{

margin:0;

background:#fdfcfb;

font-family:Segoe UI,sans-serif;

}

.gudang-container{
    max-width:1200px;
    margin:70px auto 0;
    padding:0 20px;
}

.gudang-box{

background:#a38463;

padding:25px;

border-radius:8px;

}

.box-header{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:20px;

}

.box-title{

color:white;

font-size:24px;

font-weight:bold;

}

.search-box{

padding:10px 18px;

border:none;

border-radius:25px;

width:250px;

outline:none;

}

.table-gudang{

width:100%;

border-collapse:collapse;

background:white;

border-radius:8px;

overflow:hidden;

}

.table-gudang th{

background:#c4a484;

color:white;

padding:14px;

font-size:14px;

}

.table-gudang td{

padding:12px;

border-bottom:1px solid #eee;

text-align:center;

}

.table-gudang input{

width:100%;

padding:7px;

border:1px solid #ccc;

border-radius:5px;

font-size:14px;

}

.table-gudang select{

width:100%;

padding:7px;

border:1px solid #ccc;

border-radius:5px;

}

.status-aman{

color:#2e7d32;

font-weight:bold;

}

.status-menipis{

color:#ff9800;

font-weight:bold;

}

.status-habis{

color:red;

font-weight:bold;

}

.btn-simpan{

margin-top:20px;

float:right;

background:black;

color:white;

border:none;

padding:12px 30px;

font-weight:bold;

cursor:pointer;

border-radius:5px;

}

.btn-simpan:hover{

background:#333;

}

</style>

</head>

<body>

<nav class="navbar">

    <div class="brand-title" style="margin-bottom:0;">
        Salon
    </div>

    <div class="nav-links">

        <a href="gudang_dashboard.php" class="active-gudang">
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

<form method="POST">

<div class="gudang-box">

<div class="box-header">

<h2 style="color:white;">Edit Data Produk</h2>

<form method="GET" class="search-form">

<input
type="search"
name="search"
placeholder="Cari ID atau Nama Produk..."
value="<?php echo htmlspecialchars($search); ?>"
class="search-box"
autocomplete="off">

</form>

</div>

<table class="table-gudang">

<thead>

<tr>

<th>ID Produk</th>

<th>Nama Item</th>

<th>Jenis / Kategori</th>

<th>Harga</th>

<th>Stok</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php

while($row=mysqli_fetch_assoc($query)){

if($row['stok']<=0){

$status="<span class='status-habis'>Habis</span>";

}elseif($row['stok']<=10){

$status="<span class='status-menipis'>Stok Menipis</span>";

}else{

$status="<span class='status-aman'>Aman</span>";

}

?>

<tr>

<td>

<input
type="hidden"
name="id_lama[]"
value="<?php echo $row['id_produk']; ?>">

<input
type="text"
name="id_produk[]"
value="<?php echo $row['id_produk']; ?>">

</td>

<td>

<input
type="text"
name="nama_item[]"
value="<?php echo htmlspecialchars($row['nama_item']); ?>">

</td>

<td>

<select name="jenis[]">

    <option
    value="hair"
    <?php if($row['jenis']=="hair") echo "selected"; ?>>

    Hair

    </option>

    <option
    value="body"
    <?php if($row['jenis']=="body") echo "selected"; ?>>

    Body

    </option>

</select>

</td>

<td>

<input
type="number"
name="harga[]"
value="<?php echo $row['harga']; ?>">

</td>

<td>

<input
type="number"
name="stok[]"
value="<?php echo $row['stok']; ?>"
min="0">

</td>

<td>

<?php echo $status; ?>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<button
type="submit"
name="simpan"
class="btn-simpan">

Simpan Perubahan

</button>

<div style="clear:both;"></div>

</div>

</form>

</div>

</body>

</html>