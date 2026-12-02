<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Salon - Home</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Desain khusus banner slide/grid gambar atas */
        .banner-container{
            width:100%;
            margin-bottom:50px;
        }

        .banner-item{
            width:100%;
            height:420px;
            border-radius:20px;
            overflow:hidden;
        }

        .banner-item img{
            width:100%;
            height:100%;
            object-fit:cover;
        }
        /* Desain menu kategori besar */
        .category-box {
            background: #ffffff;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            border: 1px solid #eee;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .category-box img{
            width:100%;
            height:280px;
            object-fit:cover;
            border-radius:15px;
        }

        .category-box h3{
            margin-top:15px;
            text-align:center;
            color:#594230;
            font-size:24px;
        }
            </style>
</head>
<body>

<nav class="navbar">

    <div class="brand-title" style="margin-bottom:0;">
        Salon
    </div>

    <div class="nav-links">

        <a href="home.php" class="active">Home</a>

        <a href="layanan.php">Layanan</a>

        <a href="keranjang.php">Keranjang</a>

        <a href="cabang.php">Cabang</a>

        <a href="akun.php">Akun</a>

    </div>

</nav>

<div class="content-wrapper">
    
    <div class="banner-container">
        <div class="banner-item">
            <img src="img/homepage.png" alt="Salon Banner">
        </div>
    </div>

    <h2 style="color:#594230; margin-bottom:5px;">Service List</h2>
    <p style="color:#888; margin-bottom:25px;">
        Silahkan pilih kategori perawatan yang Anda inginkan
    </p>

    <div class="grid-layanan" style="grid-template-columns:repeat(2,1fr); gap:30px;">

        <a href="layanan_hair.php" style="text-decoration:none; color:inherit;">
            <div class="category-box">
                <img src="img/hair.jpeg" alt="Hair Treatment">
                <h3>Hair Treatment</h3>
            </div>
        </a>

        <a href="layanan_body.php" style="text-decoration:none; color:inherit;">
            <div class="category-box">
                <img src="img/body.jpeg" alt="Body Treatment">
                <h3>Body Treatment</h3>
            </div>
        </a>

    </div>

</div>

</body>
</html>