<?php
include 'koneksi.php';

$error = "";

if (isset($_POST['register'])) {

    $nama_pertama  = trim($_POST['nama_pertama']);
    $nama_belakang = trim($_POST['nama_belakang']);
    $email         = trim($_POST['email']);
    $password_asli = $_POST['password'];
    $no_telepon    = trim($_POST['no_telepon']);

    // Validasi Nama
    if (empty($nama_pertama) || empty($nama_belakang)) {
        $error = "Nama depan dan nama belakang wajib diisi.";
    }

    // Validasi Email
    elseif (!preg_match('/^[A-Za-z0-9._%+-]{3,}@gmail\.com$/', $email)) {
        $error = "Email harus menggunakan @gmail.com dan minimal 3 karakter sebelum @gmail.com.";
    }

    // Validasi Password
    elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{6,}$/', $password_asli)) {
        $error = "Password minimal 6 karakter dan harus mengandung huruf serta angka.";
    }

    // Validasi Nomor Telepon
    elseif (!preg_match('/^[0-9]{10,13}$/', $no_telepon)) {
        $error = "Nomor telepon harus terdiri dari 10-13 digit angka.";
    }

    else {

        // ==========================
        // CEK EMAIL (Prepared Statement)
        // ==========================
        $stmt = mysqli_prepare($koneksi, "SELECT id FROM pelanggan WHERE email = ?");

        mysqli_stmt_bind_param($stmt, "s", $email);

        mysqli_stmt_execute($stmt);

        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {

            $error = "Email sudah terdaftar.";

            mysqli_stmt_close($stmt);

        } else {

            mysqli_stmt_close($stmt);

            // Hash Password
            $password = password_hash($password_asli, PASSWORD_DEFAULT);

            // ==========================
            // INSERT DATA (Prepared Statement)
            // ==========================
            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO pelanggan
                (nama_pertama, nama_belakang, email, password, no_telepon)
                VALUES (?, ?, ?, ?, ?)");

            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $nama_pertama,
                $nama_belakang,
                $email,
                $password,
                $no_telepon
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                header("Location: register_sukses.php");
                exit;

            } else {

                $error = "Terjadi kesalahan saat membuat akun.";

                mysqli_stmt_close($stmt);

            }

        }

    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Salon - Buat Akun</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .error-box{
            background:#ffe5e5;
            color:#c62828;
            border:1px solid #ef9a9a;
            border-radius:8px;
            padding:12px;
            margin-bottom:15px;
            text-align:center;
            font-size:14px;
            font-weight:500;
        }

        .form-group input.error{
            border:2px solid #c62828;
        }
    </style>

</head>

<body class="login-bg">

<div class="login-container">

    <h1 class="brand-title">Salon</h1>
    <h2 class="subtitle">Buat Akun</h2>

    <?php if(!empty($error)){ ?>
        <div class="error-box">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <form action="" method="POST">

        <div class="form-group">
            <input
                type="text"
                name="nama_pertama"
                placeholder="Nama Pertama"
                value="<?php echo isset($_POST['nama_pertama']) ? htmlspecialchars($_POST['nama_pertama']) : ''; ?>"
                class="<?php echo !empty($error) ? 'error' : ''; ?>"
                required>
        </div>

        <div class="form-group">
            <input
                type="text"
                name="nama_belakang"
                placeholder="Nama Belakang"
                value="<?php echo isset($_POST['nama_belakang']) ? htmlspecialchars($_POST['nama_belakang']) : ''; ?>"
                class="<?php echo !empty($error) ? 'error' : ''; ?>"
                required>
        </div>

        <div class="form-group">
            <input
                type="email"
                name="email"
                placeholder="Alamat Email"
                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                pattern="[A-Za-z0-9._%+-]{3,}@gmail.com"
                title="Gunakan email Gmail. Contoh: abc@gmail.com"
                class="<?php echo !empty($error) ? 'error' : ''; ?>"
                required>
        </div>

        <div class="form-group">
            <input
                type="password"
                name="password"
                placeholder="Password"
                minlength="6"
                pattern="^(?=.*[A-Za-z])(?=.*[0-9]).{6,}$"
                title="Password minimal 6 karakter dan harus mengandung huruf serta angka."
                class="<?php echo !empty($error) ? 'error' : ''; ?>"
                required>
        </div>

        <div class="form-group">
            <input
                type="text"
                name="no_telepon"
                placeholder="No. Telepon"
                maxlength="13"
                inputmode="numeric"
                value="<?php echo isset($_POST['no_telepon']) ? htmlspecialchars($_POST['no_telepon']) : ''; ?>"
                class="<?php echo !empty($error) ? 'error' : ''; ?>"
                oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                required>
        </div>

        <button
            type="submit"
            name="register"
            class="btn-primary">
            BUAT AKUN
        </button>

    </form>

</div>

</body>
</html>