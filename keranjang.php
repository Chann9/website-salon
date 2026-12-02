<?php
session_start();
include 'koneksi.php';

/* ==========================
   HAPUS DARI KERANJANG
========================== */

if (isset($_GET['hapus'])) {

    $id_hapus = (int) $_GET['hapus'];

    if (isset($_SESSION['keranjang'])) {

        $key = array_search($id_hapus, $_SESSION['keranjang']);

        if ($key !== false) {

            unset($_SESSION['keranjang'][$key]);

            $_SESSION['keranjang'] = array_values($_SESSION['keranjang']);

        }
    }

    header("Location: keranjang.php");
    exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Salon - Keranjang</title>

<link rel="stylesheet" href="css/style.css">

<style>

.judul{

    color:#594230;
    margin-bottom:25px;
    border-left:5px solid #bfa38a;
    padding-left:10px;

}

.item-keranjang{

    display:flex;
    justify-content:space-between;
    align-items:center;

    background:white;

    padding:20px;

    margin-bottom:20px;

    border-radius:15px;

    box-shadow:0 2px 10px rgba(0,0,0,.08);

}

.item-kiri{

    display:flex;
    align-items:center;
    gap:20px;

}

.item-kiri img{

    width:140px;
    height:140px;
    object-fit:cover;
    border-radius:12px;

}

.item-info h3{

    color:#594230;
    margin-bottom:10px;

}

.item-info p{

    margin:6px 0;
    color:#666;

}

.harga{

    font-size:18px;
    font-weight:bold;
    color:#8c6b4f;

}

.btn-hapus{

    padding:10px 18px;

    background:#d9534f;

    color:white;

    text-decoration:none;

    border-radius:8px;

}

.btn-hapus:hover{

    background:#b52b27;

}

.total-box{

    background:white;

    padding:25px;

    border-radius:15px;

    margin-top:30px;

    box-shadow:0 2px 10px rgba(0,0,0,.08);

}

.total{

    display:flex;

    justify-content:space-between;

    font-size:22px;

    font-weight:bold;

    color:#594230;

    margin-bottom:20px;

}

.btn-checkout{

    display:block;

    text-align:center;

    text-decoration:none;

    background:#8c6b4f;

    color:white;

    padding:15px;

    border-radius:10px;

    font-size:18px;

}

.btn-checkout:hover{

    background:#73553d;

}

.kosong{

    text-align:center;

    background:white;

    padding:50px;

    border-radius:15px;

}

.kosong h2{

    color:#594230;

}

.kosong p{

    color:#777;

}

.btn-belanja{

    display:inline-block;

    margin-top:20px;

    background:#8c6b4f;

    color:white;

    padding:12px 20px;

    border-radius:8px;

    text-decoration:none;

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

<a href="keranjang.php" class="active">Keranjang</a>

<a href="cabang.php">Cabang</a>

<a href="akun.php">Akun</a>

</div>

</nav>

<div class="content-wrapper">

<h2 class="judul">

Keranjang Saya

</h2>

<?php

if(
!isset($_SESSION['keranjang'])
||
count($_SESSION['keranjang'])==0
){

?>

<div class="kosong">

<h2>

Keranjang masih kosong

</h2>

<p>

Silakan pilih layanan terlebih dahulu.

</p>

<a
href="layanan.php"
class="btn-belanja">

Mulai Memilih Layanan

</a>

</div>

<?php

}else{

$ids = implode(",",$_SESSION['keranjang']);

$query = mysqli_query(

$koneksi,

"SELECT * FROM layanan
WHERE id IN ($ids)"

);

while($row = mysqli_fetch_assoc($query)){

$total += $row['harga'];

?>

<div class="item-keranjang">

    <div class="item-kiri">

        <img
        src="img/<?php echo trim($row['gambar']); ?>"
        alt="<?php echo $row['nama_layanan']; ?>">

        <div class="item-info">

            <h3>

                <?php echo $row['nama_layanan']; ?>

            </h3>

            <p>

                Durasi :
                <?php echo $row['durasi']; ?> Menit

            </p>

            <p class="harga">

                Rp
                <?php echo number_format($row['harga'],0,',','.'); ?>

            </p>

        </div>

    </div>

    <div>

        <a
        class="btn-hapus"
        href="keranjang.php?hapus=<?php echo $row['id']; ?>"
        onclick="return confirm('Hapus layanan ini dari keranjang?')">

        Hapus

        </a>

    </div>

</div>

<?php

}

?>

<div class="total-box">

    <div class="total">

        <span>

            Total

        </span>

        <span>

            Rp
            <?php echo number_format($total,0,',','.'); ?>

        </span>

    </div>

    <a
    href="checkout.php"
    class="btn-checkout">

    Lanjut ke Checkout

    </a>

</div>

<?php

}

?>

</div>

</body>

</html>