<?php
session_start();

// Proteksi: Jika belum login di login_pegawai.php, tendang balik
if (!isset($_SESSION['temp_pegawai'])) {
    header("Location: login_pegawai.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_input = trim($_POST['id_pegawai']);
    $data_pegawai = $_SESSION['temp_pegawai'];

    // Validasi apakah ID yang diinput sesuai dengan ID akun yang login di database
    if ($id_input === $data_pegawai['id_pegawai']) {
        // Login Sukses! Pindahkan data ke session utama pelacakan
        $_SESSION['pegawai_valid'] = $data_pegawai;
        unset($_SESSION['temp_pegawai']); // Bersihkan session sementara

        // Alur otomatisasi lempar halaman berdasarkan divisi di database
        if ($data_pegawai['divisi'] === 'kasir') {
            header("Location: kasir_dashboard.php");
        } elseif ($data_pegawai['divisi'] === 'gudang') {
            header("Location: gudang_dashboard.php");
        } elseif ($data_pegawai['divisi'] === 'admin') {
            header("Location: admin_dashboard.php");
        }
        exit();
    } else {
        echo "<script>alert('ID Pegawai salah atau tidak cocok dengan akun login!'); window.location.href='verifikasi_id.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Salon - Verifikasi ID</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .main-card { background: #ffffff; width: 1000px; max-width: 100%; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 100px 40px; display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative; }
        .logo-left { position: absolute; top: 40px; left: 40px; font-family: 'Times New Roman', serif; font-size: 26px; font-weight: bold; color: #333; text-decoration: none; }
        h1 { font-size: 26px; font-weight: 500; color: #111; margin-bottom: 8px; }
        p { font-size: 13px; color: #777; margin-bottom: 35px; }
        .form-container { width: 100%; max-width: 380px; text-align: center; }
        .input-group { margin-bottom: 16px; }
        .input-group input { width: 100%; padding: 16px 24px; background-color: #b0916e; border: none; border-radius: 14px; font-size: 15px; color: #ffffff; text-align: center; outline: none; }
        .input-group input::placeholder { color: rgba(255,255,255,0.85); }
        .btn-black { width: 100%; padding: 16px; background-color: #000000; color: #ffffff; border: none; border-radius: 14px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="main-card">
        <a href="login_pegawai.php" class="logo-left"><i>S</i>alon</a>
        <h1>Selamat Datang</h1>
        <p>Masuk Melalui ID Pegawai</p>
        <form class="form-container" action="" method="POST">
            <div class="input-group">
                <input type="text" name="id_pegawai" placeholder="ID Pegawai" required>
            </div>
            <button type="submit" class="btn-black">Masuk</button>
        </form>
    </div>
</body>
</html>