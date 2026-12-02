<?php
session_start();
include 'koneksi.php';

/* ==========================
   AMBIL DATA CABANG
========================== */

$query = mysqli_query(
    $koneksi,
    "SELECT *
     FROM cabang
     ORDER BY id_cabang ASC"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Salon - Cabang</title>

<link rel="stylesheet" href="css/style.css">

<style>

.branch-container{

    max-width:1100px;
    margin:auto;

}

.branch-title{

    color:#594230;
    margin-bottom:30px;
    border-left:5px solid #bfa38a;
    padding-left:10px;

}

.branch-grid{

    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:30px;

}

.branch-card{

    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 2px 10px rgba(0,0,0,.08);

}

.branch-card img{

    width:100%;
    height:220px;
    object-fit:cover;

}

.branch-info{

    padding:20px;

}

.branch-info h3{

    color:#594230;
    margin-bottom:10px;

}

.branch-info p{

    color:#666;
    margin:8px 0;
    line-height:1.6;

}

@media(max-width:900px){

.branch-grid{

grid-template-columns:repeat(2,1fr);

}

}

@media(max-width:600px){

.branch-grid{

grid-template-columns:1fr;

}

}

</style>

</head>

<body>

<nav class="navbar">

<div class="brand-title" style="margin-bottom:0;">

Salon

</div>

<div class="nav-links">

<a href="home.php">Home</a>

<a href="layanan.php">Layanan</a>

<a href="keranjang.php">Keranjang</a>

<a href="cabang.php" class="active">Cabang</a>

<a href="akun.php">Akun</a>

</div>

</nav>

<div class="content-wrapper">

<div class="branch-container">

<h2 class="branch-title">

Cabang Salon

</h2>

<div class="branch-grid">

<?php
while($cabang=mysqli_fetch_assoc($query)){
?>

<div class="branch-card">

<img
src="img/<?php echo trim($cabang['gambar']); ?>"
alt="<?php echo $cabang['nama_cabang']; ?>">

<div class="branch-info">

<h3>

<?php echo $cabang['nama_cabang']; ?>

</h3>

<p>

<?php echo $cabang['alamat']; ?>

</p>

<p>

<b>Telepon :</b>

<?php echo $cabang['telepon']; ?>

</p>

</div>

</div>

<?php
}
?>

</div>

</div>

</div>

</body>

</html>