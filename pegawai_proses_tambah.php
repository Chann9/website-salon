<?php
session_start();
include 'koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['pegawai_valid']) || $_SESSION['pegawai_valid']['divisi'] != 'admin') {
    header("Location: login_pegawai.php");
    exit();
}

// Ambil data dari form
$nama_pegawai = mysqli_real_escape_string($koneksi, $_POST['nama_pegawai']);
$username     = mysqli_real_escape_string($koneksi, $_POST['username']);
$password     = password_hash($_POST['password'], PASSWORD_DEFAULT);
$divisi       = mysqli_real_escape_string($koneksi, $_POST['divisi']);

// Cek apakah username sudah digunakan
$cek = mysqli_query($koneksi, "SELECT * FROM pegawai WHERE username='$username'");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
            alert('Username sudah digunakan!');
            window.history.back();
          </script>";
    exit();
}

// Membuat ID Pegawai Otomatis
$queryID = mysqli_query($koneksi, "SELECT MAX(id_pegawai) AS id_terbesar FROM pegawai");
$dataID = mysqli_fetch_assoc($queryID);

$idTerbesar = $dataID['id_terbesar'];

if ($idTerbesar) {

    $urutan = (int) substr($idTerbesar, 2);
    $urutan++;

} else {

    $urutan = 1;

}

$id_pegawai = "PG" . str_pad($urutan, 3, "0", STR_PAD_LEFT);

// Simpan data
$query = mysqli_query($koneksi, "
INSERT INTO pegawai
(
id_pegawai,
nama_pegawai,
username,
password,
divisi
)
VALUES
(
'$id_pegawai',
'$nama_pegawai',
'$username',
'$password',
'$divisi'
)
");

if ($query) {

    echo "<script>
            alert('Pegawai berhasil ditambahkan.');
            window.location='admin_dashboard.php?page=pegawai';
          </script>";

} else {

    echo "<script>
            alert('Gagal menambahkan pegawai!');
            window.history.back();
          </script>";

}
?>