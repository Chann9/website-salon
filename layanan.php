<?php
session_start();
include 'koneksi.php';

/* ==========================
   TAMBAH KE KERANJANG
========================== */

if (isset($_POST['tambah'])) {

    $id_layanan = (int) $_POST['id_layanan'];

    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }

    if (!in_array($id_layanan, $_SESSION['keranjang'])) {

        $_SESSION['keranjang'][] = $id_layanan;
        $pesan = "Layanan berhasil ditambahkan ke keranjang.";

    } else {

        $pesan = "Layanan sudah ada di keranjang.";

    }

}

/* ==========================
   AMBIL DATA HAIR
========================== */

$queryHair = mysqli_query(
    $koneksi,
    "SELECT * FROM layanan
    WHERE kategori='hair'
    ORDER BY nama_layanan ASC"
);

/* ==========================
   AMBIL DATA BODY
========================== */

$queryBody = mysqli_query(
    $koneksi,
    "SELECT * FROM layanan
    WHERE kategori='body'
    ORDER BY nama_layanan ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Salon - Layanan</title>

<link rel="stylesheet" href="css/style.css">

<style>

.pesan{

    background:#e8f5e9;
    color:#2e7d32;
    padding:12px;
    border-radius:10px;
    margin-bottom:20px;
    text-align:center;
    font-weight:bold;

}

.card-layanan button{

    width:100%;
    margin-top:10px;

}

.card-layanan img{

    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:10px;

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

<a href="layanan.php" class="active">Layanan</a>

<a href="keranjang.php">Keranjang</a>

<a href="cabang.php">Cabang</a>

<a href="akun.php">Akun</a>

</div>

</nav>

<div class="content-wrapper">

<h2 style="color:#594230;margin-bottom:25px;">

Perawatan & Layanan

</h2>

<?php
if(isset($pesan)){
?>

<div class="pesan">

<?php echo $pesan; ?>

</div>

<?php
}
?>

<!-- ===================== HAIR ===================== -->

<h2 style="
color:#594230;
margin-bottom:20px;
border-left:5px solid #bfa38a;
padding-left:10px;
">

Hair Care

</h2>

<div class="grid-layanan">

<?php while($row = mysqli_fetch_assoc($queryHair)){ ?>

<div class="card-layanan">

<img
src="img/<?php echo trim($row['gambar']); ?>"
alt="<?php echo $row['nama_layanan']; ?>">

<h3>

<?php echo $row['nama_layanan']; ?>

</h3>

<p>

Durasi <?php echo $row['durasi']; ?> Menit

</p>

<p class="harga">

Mulai dari Rp
<?php echo number_format($row['harga'],0,',','.'); ?>

</p>

<form method="POST">

<input
type="hidden"
name="id_layanan"
value="<?php echo $row['id']; ?>">

<button
type="submit"
name="tambah"
class="btn-primary">

Tambah ke Keranjang

</button>

</form>

</div>

<?php } ?>

</div>

<br><br>

<!-- ===================== BODY ===================== -->

<h2 style="
color:#594230;
margin-bottom:20px;
border-left:5px solid #bfa38a;
padding-left:10px;
">

Body Care

</h2>

<div class="grid-layanan">

<?php while($row = mysqli_fetch_assoc($queryBody)){ ?>

<div class="card-layanan">

<img
src="img/<?php echo trim($row['gambar']); ?>"
alt="<?php echo $row['nama_layanan']; ?>">

<h3>

<?php echo $row['nama_layanan']; ?>

</h3>

<p>

Durasi <?php echo $row['durasi']; ?> Menit

</p>

<p class="harga">

Mulai dari Rp
<?php echo number_format($row['harga'],0,',','.'); ?>

</p>

<form method="POST">

<input
type="hidden"
name="id_layanan"
value="<?php echo $row['id']; ?>">

<button
type="submit"
name="tambah"
class="btn-primary">

Tambah ke Keranjang

</button>

</form>

</div>

<?php } ?>

</div>

</div>

</body>
</html>