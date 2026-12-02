<?php
session_start();
include 'koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['pegawai_valid']) || $_SESSION['pegawai_valid']['divisi'] != 'admin') {
    header("Location: login_pegawai.php");
    exit();
}

// Ambil ID Pegawai
if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php?page=pegawai");
    exit();
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// Ambil data pegawai
$query = mysqli_query($koneksi, "SELECT * FROM pegawai WHERE id_pegawai='$id'");

if(mysqli_num_rows($query)==0){
    echo "<script>
            alert('Data pegawai tidak ditemukan!');
            window.location='admin_dashboard.php?page=pegawai';
          </script>";
    exit();
}

$data = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Edit Pegawai</title>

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
background:white;
box-shadow:0 2px 10px rgba(0,0,0,.05);

}

.logo{

font-size:32px;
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
box-shadow:0 4px 15px rgba(0,0,0,.08);

}

h2{

color:#8c6239;
margin-bottom:30px;

}

.form-group{

margin-bottom:18px;

}

label{

display:block;
margin-bottom:8px;
font-weight:bold;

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

padding:12px 20px;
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
padding:12px 20px;
text-decoration:none;
border-radius:6px;
margin-right:10px;

}

</style>

</head>

<body>

<div class="navbar">

<a href="admin_dashboard.php" class="logo">
Salon
</a>

</div>

<div class="container">

<h2>Edit Pegawai</h2>

<form action="pegawai_proses_edit.php" method="POST">

<input
type="hidden"
name="id_pegawai"
value="<?php echo $data['id_pegawai']; ?>">

<div class="form-group">

<label>Nama Pegawai</label>

<input
type="text"
name="nama_pegawai"
value="<?php echo $data['nama_pegawai']; ?>"
required>

</div>

<div class="form-group">

<label>Username</label>

<input
type="text"
name="username"
value="<?php echo $data['username']; ?>"
required>

</div>

<div class="form-group">

<label>Password Baru</label>

<input
type="password"
name="password"
placeholder="Kosongkan jika tidak ingin diubah">

</div>

<div class="form-group">

<label>Divisi</label>

<select
name="divisi"
required>

<option value="admin"
<?php if($data['divisi']=="admin") echo "selected"; ?>>
Admin
</option>

<option value="kasir"
<?php if($data['divisi']=="kasir") echo "selected"; ?>>
Kasir
</option>

<option value="gudang"
<?php if($data['divisi']=="gudang") echo "selected"; ?>>
Gudang
</option>

</select>

</div>

<br>

<a
href="admin_dashboard.php?page=pegawai"
class="btn-kembali">

Kembali

</a>

<button
type="submit"
class="btn btn-simpan">

Simpan Perubahan

</button>

</form>

</div>

</body>
</html>