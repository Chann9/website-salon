<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'koneksi.php';

// 1. Proteksi Halaman: Pastikan pelanggan sudah login terlebih dahulu
if (!isset($_SESSION['pelanggan'])) {
    header("Location: login.php");
    exit();
}

// Ambil ID dari session (Cek apakah menggunakan key 'id' atau 'id_pelanggan')
$id_pelanggan = isset($_SESSION['pelanggan']['id']) ? $_SESSION['pelanggan']['id'] : (isset($_SESSION['pelanggan']['id_pelanggan']) ? $_SESSION['pelanggan']['id_pelanggan'] : 0);

// Ambil data profil terbaru langsung dari database
$query_user = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id = '$id_pelanggan'");
$user_data  = mysqli_fetch_assoc($query_user);

// Jika data user tidak ditemukan di database, buat array kosong agar tidak crash
if (!$user_data) {
    $user_data = [
        'nama_pertama' => '',
        'nama_belakang' => '',
        'email' => '',
        'no_telepon' => ''
    ];
}

// 2. PROSES UPDATE AKUN
if (isset($_POST['action_update_akun'])) {
    $nama_depan  = mysqli_real_escape_string($koneksi, trim($_POST['nama_pertama']));
    $nama_belakg = mysqli_real_escape_string($koneksi, trim($_POST['nama_belakang']));
    $email_baru  = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $telepon     = mysqli_real_escape_string($koneksi, trim($_POST['no_telepon']));

    $update_query = "UPDATE pelanggan SET 
                     nama_pertama = '$nama_depan', 
                     nama_belakang = '$nama_belakg', 
                     email = '$email_baru', 
                     no_telepon = '$telepon' 
                     WHERE id = '$id_pelanggan'";

    if (mysqli_query($koneksi, $update_query)) {
        $_SESSION['pelanggan']['nama_pertama']  = $nama_depan;
        $_SESSION['pelanggan']['nama_belakang'] = $nama_belakg;
        echo "<script>alert('Profil akun berhasil diperbarui!'); window.location.href='akun.php';</script>";
        exit();
    }
}

// 3. PROSES UPDATE PASSWORD
if (isset($_POST['action_update_pass'])) {
    $pass_lama  = mysqli_real_escape_string($koneksi, trim($_POST['pass_lama']));
    $pass_baru  = mysqli_real_escape_string($koneksi, trim($_POST['pass_baru']));
    $pass_conf  = mysqli_real_escape_string($koneksi, trim($_POST['pass_konfirmasi']));

    if (isset($user_data['password']) && $pass_lama !== $user_data['password']) {
        echo "<script>alert('Gagal! Password lama yang Anda masukkan salah.'); window.location.href='akun.php';</script>";
        exit();
    } elseif ($pass_baru !== $pass_conf) {
        echo "<script>alert('Gagal! Konfirmasi password baru tidak cocok.'); window.location.href='akun.php';</script>";
        exit();
    } else {
        mysqli_query($koneksi, "UPDATE pelanggan SET password = '$pass_baru' WHERE id = '$id_pelanggan'");
        echo "<script>alert('Password Anda berhasil diganti!'); window.location.href='akun.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Salon - Akun</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family: Arial, sans-serif;
            background:#fdfcfb;
            margin:0;
            color:#333;
        }
        .profile-container { max-width: 1100px; margin: 0 auto; padding: 40px 20px; font-family: Arial, sans-serif; }
        .profile-main-title { font-size: 32px; font-weight: bold; color: #4a3525; margin-bottom: 40px; }
        .account-top-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; margin-bottom: 50px; align-items: start; }
        .column-title { font-size: 18px; font-weight: bold; color: #4a3525; margin-bottom: 20px; margin-top: 0; }
        .form-profile-group { margin-bottom: 15px; }
        .form-profile-group input { width: 100%; padding: 14px; background-color: #f5f5f5; border: none; border-radius: 4px; font-size: 14px; color: #333; box-sizing: border-box; outline: none; }
        .btn-ubah-profile { background-color: #bfa38a; color: #ffffff; border: none; padding: 10px 35px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; float: right; margin-top: 5px; }
        .btn-ubah-profile:hover { background-color: #a88e76; }
        .bottom-history-section { width: 100%; margin-top: 20px; }
        .table-riwayat-mockup { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-riwayat-mockup th { background-color: #bfa38a; color: #ffffff; padding: 12px; text-align: left; font-size: 14px; border: 1px solid #dcd1c4; }
        .table-riwayat-mockup td { padding: 12px; font-size: 14px; color: #333; border: 1px solid #e2e2e2; background-color: #ffffff; }
        .row-total-harga td { background-color: #e6dfd9; font-weight: bold; color: #4a3525; }
        .clear-float { clear: both; }
        
        /* Style Navbar Atas */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 25px 60px; background-color: #fff; box-shadow: 0 2px 15px rgba(0,0,0,0.02); }
        .brand-title { font-family: Arial, sans-serif; font-size: 32px; font-weight: bold; color: #8c6239; text-decoration: none; }
        .nav-links { display: flex; gap: 35px; list-style: none; }
        .nav-links a { text-decoration: none; font-size: 16px; color: #555; font-weight: 500; }
        .nav-links a.active { color: #8c6239; font-weight: bold; }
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

        <a href="cabang.php">Cabang</a>

        <a href="akun.php" class="active">Akun</a>

    </div>

</nav>

<div class="profile-container">
    <div class="profile-main-title">Profile</div>

    <div class="account-top-grid">
        <div class="left-side-form">
            <h3 class="column-title">Update Akun</h3>
            <form action="" method="POST">
                <input type="hidden" name="action_update_akun" value="1">
                <div class="form-profile-group">
                    <input type="text" name="nama_pertama" placeholder="Nama Pertama" value="<?php echo htmlspecialchars($user_data['nama_pertama'] ?? ''); ?>" required>
                </div>
                <div class="form-profile-group">
                    <input type="text" name="nama_belakang" placeholder="Nama Belakang" value="<?php echo htmlspecialchars($user_data['nama_belakang'] ?? ''); ?>" required>
                </div>
                <div class="form-profile-group">
                    <input type="email" name="email" placeholder="Alamat Email" value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>" required>
                </div>
                <div class="form-profile-group">
                    <input type="text" name="no_telepon" placeholder="No. Telepon" value="<?php echo htmlspecialchars($user_data['no_telepon'] ?? ''); ?>" required>
                </div>
                <button type="submit" class="btn-ubah-profile">UBAH</button>
                <div class="clear-float"></div>
            </form>
        </div>

        <div class="right-side-form">
            <h3 class="column-title">Update Password</h3>
            <form action="" method="POST">
                <input type="hidden" name="action_update_pass" value="1">
                <div class="form-profile-group">
                    <input type="password" name="pass_lama" placeholder="Password lama" required>
                </div>
                <div class="form-profile-group">
                    <input type="password" name="pass_baru" placeholder="Password baru" required>
                </div>
                <div class="form-profile-group">
                    <input type="password" name="pass_konfirmasi" placeholder="Confirmasi password" required>
                </div>
                <button type="submit" class="btn-ubah-profile">UBAH</button>
                <div class="clear-float"></div>
            </form>
        </div>
    </div>

    <div class="bottom-history-section">
        <h3 class="column-title">Riwayat Pemesanan</h3>
        <table class="table-riwayat-mockup">
            <thead>
            <tr>

                <th style="width:18%;">ID Transaksi</th>

                <th style="width:15%;">Jumlah Transaksi</th>

                <th style="width:35%;">Treatment / Barang</th>

                <th style="width:17%;">Tanggal Booking</th>

                <th style="width:15%;">Total Harga</th>

            </tr>
            </thead>
            <tbody>

                <?php

                $query_tx = mysqli_query($koneksi,"
                SELECT *
                FROM transaksi
                WHERE id_pelanggan='$id_pelanggan'
                ORDER BY tanggal_transaksi DESC
                ");

                if(mysqli_num_rows($query_tx)>0){

                    while($tx=mysqli_fetch_assoc($query_tx)){

                        $id_tx=$tx['id_transaksi'];

                        $query_detail = mysqli_query($koneksi, "
    SELECT
        dt.jumlah,
        pl.nama_item
    FROM detail_transaksi dt
    JOIN produk_layanan pl
        ON dt.id_layanan = pl.id_produk
    WHERE dt.id_transaksi = '$id_tx'
");

                        if(mysqli_num_rows($query_detail)==0){
                            continue;
                        }

                        $jumlah_item=0;

                        $list_treatment=[];

                        while($detail=mysqli_fetch_assoc($query_detail)){

                            $jumlah_item += $detail['jumlah'];

                            $list_treatment[] =
                            $detail['nama_item']." (x".$detail['jumlah'].")";

                        }

                ?>

                <tr>

                    <td>

                        <strong><?php echo $id_tx; ?></strong>

                    </td>

                    <td>

                        <?php echo $jumlah_item; ?> Item

                    </td>

                    <td>

                        <?php echo implode(",<br><br>",$list_treatment); ?>

                    </td>

                    <td>

                        <?php echo date("d-m-Y",strtotime($tx['tanggal_transaksi'])); ?>

                    </td>

                    <td>

                        Rp <?php echo number_format($tx['total_bayar'],0,",","."); ?>

                    </td>

                </tr>

                <?php

                    }

                }else{

                ?>

                <tr>

                <td colspan="5" style="text-align:center;padding:25px;color:#777;">

                Belum ada riwayat pemesanan.

                </td>

                </tr>

                <?php

                }

                ?>

            </tbody>
        </table>
        <div class="clear-float"></div>
    </div>
</div>

</body>
</html>