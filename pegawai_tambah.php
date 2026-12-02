<?php
session_start();
include 'koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['pegawai_valid']) || $_SESSION['pegawai_valid']['divisi'] != 'admin') {
    header("Location: login_pegawai.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Pegawai</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f8f8f8;
}

.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 60px;
    background:#fff;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
}

.logo{
    font-size:30px;
    font-family:"Times New Roman";
    color:#8c6239;
    font-weight:bold;
    text-decoration:none;
}

.container{

    width:700px;
    margin:40px auto;
    background:white;
    padding:35px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);

}

h2{

    margin-bottom:30px;
    color:#8c6239;

}

.form-group{

    margin-bottom:18px;

}

label{

    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#444;

}

input,
select{

    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:6px;
    font-size:15px;

}

.btn{

    padding:12px 22px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:15px;

}

.btn-simpan{

    background:#8c6239;
    color:white;

}

.btn-simpan:hover{

    background:#6f4c2e;

}

.btn-kembali{

    background:#999;
    color:white;
    text-decoration:none;
    padding:12px 22px;
    border-radius:6px;
    margin-right:10px;

}

</style>

</head>
<body>

<div class="navbar">
    <a href="admin_dashboard.php" class="logo">Salon</a>
</div>

<div class="container">

<h2>Tambah Pegawai</h2>

<form action="pegawai_proses_tambah.php" method="POST">

<div class="form-group">
<label>Nama Pegawai</label>
<input
type="text"
name="nama_pegawai"
required>
</div>

<div class="form-group">
<label>Username</label>
<input
type="text"
name="username"
required>
</div>

<div class="form-group">
<label>Password</label>
<input
type="password"
name="password"
required>
</div>

<div class="form-group">
<label>Divisi</label>

<select name="divisi" required>

<option value="">-- Pilih Divisi --</option>

<option value="admin">
Admin
</option>

<option value="kasir">
Kasir
</option>

<option value="gudang">
Gudang
</option>

</select>

</div>

<br>

<a href="admin_dashboard.php?page=pegawai"
class="btn-kembali">
Kembali
</a>

<button
type="submit"
class="btn btn-simpan">
Simpan Pegawai
</button>

</form>

</div>

</body>
</html>